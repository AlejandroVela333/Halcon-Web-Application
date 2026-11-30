<?php

namespace Tests\Feature;

use App\Customer;
use App\EvidencePhoto;
use App\Material;
use App\Order;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Evidence3WorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed();
    }

    public function test_customer_number_is_required_for_public_search()
    {
        $this->get(route('orders.track', ['invoice_number' => 'HAL-1001']))
            ->assertSessionHasErrors('customer_number');
    }

    public function test_invoice_number_is_required_for_public_search()
    {
        $this->get(route('orders.track', ['customer_number' => 'CUST-001']))
            ->assertSessionHasErrors('invoice_number');
    }

    public function test_matching_customer_and_invoice_combination_finds_order()
    {
        $this->get(route('orders.track', ['customer_number' => 'CUST-001', 'invoice_number' => 'HAL-1001']))
            ->assertOk()->assertSee('HAL-1001')->assertSee('CUST-001');
    }

    public function test_mismatched_customer_and_invoice_combination_does_not_find_order()
    {
        $this->get(route('orders.track', ['customer_number' => 'CUST-002', 'invoice_number' => 'HAL-1001']))
            ->assertRedirect(route('home'))->assertSessionHasErrors('search');
    }

    public function test_delivered_public_result_shows_delivery_photo()
    {
        $this->get(route('orders.track', ['customer_number' => 'CUST-002', 'invoice_number' => 'HAL-1004']))
            ->assertOk()->assertSee('Delivery Evidence')->assertSee('demo-delivery.png');
    }

    public function test_non_delivered_public_result_does_not_show_delivery_photo()
    {
        $this->get(route('orders.track', ['customer_number' => 'CUST-002', 'invoice_number' => 'HAL-1003']))
            ->assertOk()->assertDontSee('Delivery Evidence')->assertDontSee('demo-delivery.png');
    }

    public function test_guest_cannot_enter_dashboard()
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_inactive_user_cannot_log_in()
    {
        $this->post('/login', ['email' => 'route.inactive@halcon.test', 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_administrator_can_enter_users()
    {
        $this->actingAs($this->user('admin@halcon.test'))->get(route('users.index'))->assertOk();
    }

    public function test_sales_cannot_enter_users()
    {
        $this->assertRoleCannotEnterUsers('sales@halcon.test');
    }

    public function test_purchasing_cannot_enter_users()
    {
        $this->assertRoleCannotEnterUsers('purchasing@halcon.test');
    }

    public function test_warehouse_cannot_enter_users()
    {
        $this->assertRoleCannotEnterUsers('warehouse@halcon.test');
    }

    public function test_route_cannot_enter_users()
    {
        $this->assertRoleCannotEnterUsers('route@halcon.test');
    }

    public function test_permission_denial_renders_custom_403_blade()
    {
        $this->actingAs($this->user('sales@halcon.test'))->get(route('users.index'))
            ->assertForbidden()
            ->assertSee('You do not have permission to view this page.')
            ->assertSee('Back to Dashboard');
    }

    public function test_only_route_can_upload_photographic_evidence()
    {
        $order = Order::where('invoice_number', 'HAL-1003')->firstOrFail();

        foreach (['admin@halcon.test', 'sales@halcon.test', 'purchasing@halcon.test', 'warehouse@halcon.test'] as $email) {
            $this->actingAs($this->user($email))->post(route('orders.evidence', $order), [
                'evidence_photo' => UploadedFile::fake()->image('forbidden.jpg'),
            ])->assertForbidden();
        }

        $this->actingAs($this->user('route@halcon.test'))->post(route('orders.evidence', $order), [
            'evidence_photo' => UploadedFile::fake()->image('route-proof.jpg'),
        ])->assertRedirect(route('orders.show', $order));

        $this->assertDatabaseHas('evidence_photos', ['order_id' => $order->id, 'uploaded_by' => $this->user('route@halcon.test')->id]);
    }

    public function test_sales_creates_order_with_ordered_status_and_alert()
    {
        $response = $this->actingAs($this->user('sales@halcon.test'))
            ->post(route('orders.store'), $this->newOrderPayload('HAL-3001'));

        $order = Order::where('invoice_number', 'HAL-3001')->firstOrFail();
        $response->assertRedirect(route('orders.show', $order))->assertSessionHas('success', 'Order created successfully.');
        $this->assertSame(Order::STATUS_ORDERED, $order->status);
    }

    public function test_warehouse_moves_order_through_preparation_states()
    {
        $order = Order::where('invoice_number', 'HAL-1001')->firstOrFail();
        $warehouse = $this->user('warehouse@halcon.test');

        $this->actingAs($warehouse)->patch(route('orders.status', $order), ['status' => Order::STATUS_IN_PROCESS])
            ->assertRedirect(route('orders.show', $order));
        $this->assertSame(Order::STATUS_IN_PROCESS, $order->fresh()->status);

        $this->actingAs($warehouse)->patch(route('orders.status', $order), ['status' => Order::STATUS_IN_ROUTE]);
        $this->assertSame(Order::STATUS_IN_ROUTE, $order->fresh()->status);
    }

    public function test_route_finishes_delivery_with_photo()
    {
        $order = Order::where('invoice_number', 'HAL-1003')->firstOrFail();

        $this->actingAs($this->user('route@halcon.test'))->patch(route('orders.status', $order), [
            'status' => Order::STATUS_DELIVERED,
            'evidence_photo' => UploadedFile::fake()->image('delivery.jpg', 800, 600),
        ])->assertRedirect(route('orders.show', $order));

        $this->assertSame(Order::STATUS_DELIVERED, $order->fresh()->status);
        $this->assertDatabaseHas('evidence_photos', ['order_id' => $order->id, 'type' => EvidencePhoto::TYPE_DELIVERY]);
    }

    public function test_invalid_status_transition_is_rejected()
    {
        $order = Order::where('invoice_number', 'HAL-1001')->firstOrFail();

        $this->actingAs($this->user('warehouse@halcon.test'))
            ->from(route('orders.show', $order))
            ->patch(route('orders.status', $order), ['status' => Order::STATUS_IN_ROUTE])
            ->assertRedirect(route('orders.show', $order))
            ->assertSessionHasErrors('status');

        $this->assertSame(Order::STATUS_ORDERED, $order->fresh()->status);
    }

    public function test_order_update_shows_modification_alert()
    {
        $order = Order::where('invoice_number', 'HAL-1001')->firstOrFail();
        $payload = $this->existingOrderPayload($order);
        $payload['notes'] = 'Updated for Evidence 3.';

        $this->actingAs($this->user('admin@halcon.test'))->put(route('orders.update', $order), $payload)
            ->assertSessionHas('success', 'Order updated successfully.');
    }

    public function test_archive_and_restore_are_soft_delete_workflows_with_alerts()
    {
        $order = Order::where('invoice_number', 'HAL-1001')->firstOrFail();
        $admin = $this->user('admin@halcon.test');

        $this->actingAs($admin)->delete(route('orders.destroy', $order))
            ->assertSessionHas('success', 'Order archived successfully.');
        $this->assertSoftDeleted('orders', ['id' => $order->id]);

        $this->actingAs($admin)->patch(route('archived-orders.restore', $order->id))
            ->assertSessionHas('success', 'Order restored successfully.');
        $this->assertNull(Order::withTrashed()->findOrFail($order->id)->deleted_at);
    }

    public function test_invoice_number_filter()
    {
        $this->assertFilter(['invoice_number' => 'HAL-1001'], 'HAL-1001', 'HAL-1002');
    }

    public function test_customer_number_filter()
    {
        $this->assertFilter(['customer_number' => 'CUST-002'], 'HAL-1003', 'HAL-1001');
    }

    public function test_date_filter()
    {
        $order = Order::where('invoice_number', 'HAL-1001')->firstOrFail();
        $this->assertFilter(['date' => $order->order_date->format('Y-m-d')], 'HAL-1001', 'HAL-1004');
    }

    public function test_status_filter()
    {
        $this->assertFilter(['status' => Order::STATUS_DELIVERED], 'HAL-1004', 'HAL-1001');
    }

    private function assertRoleCannotEnterUsers($email)
    {
        $this->actingAs($this->user($email))->get(route('users.index'))->assertForbidden();
    }

    private function assertFilter(array $filters, $visibleInvoice, $hiddenInvoice)
    {
        $this->actingAs($this->user('admin@halcon.test'))->get(route('orders.index', $filters))
            ->assertOk()->assertSeeText($visibleInvoice)->assertDontSeeText($hiddenInvoice);
    }

    private function user($email)
    {
        return User::where('email', $email)->firstOrFail();
    }

    private function newOrderPayload($invoice)
    {
        return [
            'invoice_number' => $invoice,
            'customer_id' => Customer::firstOrFail()->id,
            'order_date' => now()->format('Y-m-d H:i:s'),
            'delivery_address' => 'Evidence 3 test address',
            'notes' => 'Evidence 3 automated test.',
            'material_id' => Material::firstOrFail()->id,
            'quantity' => 3,
        ];
    }

    private function existingOrderPayload(Order $order)
    {
        $order->load('details');

        return [
            'invoice_number' => $order->invoice_number,
            'customer_id' => $order->customer_id,
            'order_date' => $order->order_date->format('Y-m-d H:i:s'),
            'delivery_address' => $order->delivery_address,
            'notes' => $order->notes,
            'material_id' => $order->details->first()->material_id,
            'quantity' => $order->details->first()->quantity,
        ];
    }
}
