<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Family;
use App\Models\Payment;
use App\Models\Classes;
use App\Models\Student;
use App\Models\PaymentItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Mail;
use App\Mail\PaymentInvoice;

class PaymentInvoiceTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $user;
    protected $family;
    protected $payment;

    protected function setUp(): void
    {
        parent::setUp();

        // Create test data
        $this->user = User::factory()->create([
            'email' => 'arbianindra7@gmail.com',
            'email_verified_at' => now(),
        ]);

        $this->family = Family::factory()->create([
            'user_id' => $this->user->id,
            'guardians_name' => 'John Doe',
            'guardians_phone' => '+62-812-3456-7890'
        ]);

        $this->payment = Payment::factory()->create([
            'user_id' => $this->user->id,
            'family_id' => $this->family->id,
            'amount' => 500000,
            'currency' => 'idr',
            'status' => 'succeeded',
            'payment_type' => 'class_enrollment',
            'description' => 'Payment for swimming class'
        ]);

        // Create payment items
        $class = Classes::factory()->create([
            'name' => 'Swimming Class',
            'cost' => 500000,
            'description' => 'Basic swimming lessons'
        ]);

        PaymentItem::factory()->create([
            'payment_id' => $this->payment->id,
            'item_type' => 'class',
            'class_id' => $class->id,
            'unit_price' => 500000,
            'quantity' => 1,
            'total_price' => 500000,
            'item_name' => 'Swimming Class',
            'item_description' => 'Basic swimming lessons'
        ]);
    }

    /** @test */
    public function automatic_invoice_is_sent_after_payment_success()
    {
        Mail::fake();

        // Simulate payment success by calling the automatic invoice function
        $this->actingAs($this->user, 'api');

        // This would normally be called automatically by webhook
        $this->payment->controller->sendAutomaticInvoice($this->payment);

        Mail::assertSent(PaymentInvoice::class, function ($mail) {
            return $mail->hasTo('arbianindra7@gmail.com'); // User's email
        });
    }

    /** @test */
    public function invoice_is_sent_to_user_email_automatically()
    {
        Mail::fake();

        // Simulate automatic invoice sending
        $this->actingAs($this->user, 'api');

        // Create a new payment to test automatic sending
        $newPayment = Payment::factory()->create([
            'user_id' => $this->user->id,
            'family_id' => $this->family->id,
            'amount' => 300000,
            'currency' => 'idr',
            'status' => 'succeeded',
            'payment_type' => 'monthly_fee'
        ]);

        // This simulates what happens in webhook
        app(\App\Http\Controllers\PaymentController::class)->sendAutomaticInvoice($newPayment);

        Mail::assertSent(PaymentInvoice::class, function ($mail) {
            return $mail->hasTo('arbianindra7@gmail.com'); // User's email
        });
    }

    /** @test */
    public function user_can_resend_invoice_to_different_email()
    {
        Mail::fake();

        $response = $this->actingAs($this->user, 'api')
            ->postJson('/api/payments/resend-invoice', [
                'payment_id' => $this->payment->id,
                'email' => 'arbianindra7@gmail.com'
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Invoice email resent successfully'
            ]);

        Mail::assertSent(PaymentInvoice::class, function ($mail) {
            return $mail->hasTo('arbianindra7@gmail.com');
        });
    }

    /** @test */
    public function user_cannot_send_invoice_for_other_users_payment()
    {
        $otherUser = User::factory()->create();
        $otherPayment = Payment::factory()->create([
            'user_id' => $otherUser->id
        ]);

        $response = $this->actingAs($this->user, 'api')
            ->postJson('/api/payments/send-invoice', [
                'payment_id' => $otherPayment->id,
                'email' => 'arbianindra7@gmail.com'
            ]);

        $response->assertStatus(403)
            ->assertJson([
                'success' => false,
                'message' => 'Unauthorized access to payment'
            ]);
    }

    /** @test */
    public function invoice_requires_valid_payment_id()
    {
        $response = $this->actingAs($this->user, 'api')
            ->postJson('/api/payments/send-invoice', [
                'payment_id' => 99999,
                'email' => 'arbianindra7@gmail.com'
            ]);

        $response->assertStatus(404)
            ->assertJson([
                'success' => false,
                'message' => 'Payment not found'
            ]);
    }

    /** @test */
    public function invoice_requires_valid_email()
    {
        $response = $this->actingAs($this->user, 'api')
            ->postJson('/api/payments/send-invoice', [
                'payment_id' => $this->payment->id,
                'email' => 'invalid-email'
            ]);

        $response->assertStatus(422);
    }

    /** @test */
    public function invoice_uses_family_email_when_no_email_provided()
    {
        Mail::fake();

        $response = $this->actingAs($this->user, 'api')
            ->postJson('/api/payments/send-invoice', [
                'payment_id' => $this->payment->id
            ]);

        $response->assertStatus(200);

        Mail::assertSent(PaymentInvoice::class, function ($mail) {
            return $mail->hasTo('arbianindra7@gmail.com');
        });
    }

    /** @test */
    public function invoice_email_contains_correct_data()
    {
        Mail::fake();

        $this->actingAs($this->user, 'api')
            ->postJson('/api/payments/send-invoice', [
                'payment_id' => $this->payment->id,
                'email' => 'arbianindra7@gmail.com'
            ]);

        Mail::assertSent(PaymentInvoice::class, function ($mail) {
            $this->assertEquals($this->payment->id, $mail->payment->id);
            $this->assertEquals('succeeded', $mail->payment->status);
            $this->assertEquals(500000, $mail->payment->amount);
            $this->assertEquals('idr', $mail->payment->currency);

            return true;
        });
    }

    /** @test */
    public function invoice_email_subject_is_correct()
    {
        Mail::fake();

        $this->actingAs($this->user, 'api')
            ->postJson('/api/payments/send-invoice', [
                'payment_id' => $this->payment->id,
                'email' => 'arbianindra7@gmail.com'
            ]);

        Mail::assertSent(PaymentInvoice::class, function ($mail) {
            $expectedSubject = "Invoice Pembayaran #{$this->payment->id} - Succeeded - 500,000 IDR";
            return $mail->subject === $expectedSubject;
        });
    }

    /** @test */
    public function unauthenticated_user_cannot_send_invoice()
    {
        $response = $this->postJson('/api/payments/send-invoice', [
            'payment_id' => $this->payment->id,
            'email' => 'arbianindra7@gmail.com'
        ]);

        $response->assertStatus(401);
    }

    /** @test */
    public function invoice_can_be_sent_for_different_payment_types()
    {
        Mail::fake();

        // Test registration fee payment
        $registrationPayment = Payment::factory()->create([
            'user_id' => $this->user->id,
            'family_id' => $this->family->id,
            'amount' => 100000,
            'currency' => 'idr',
            'status' => 'succeeded',
            'payment_type' => 'registration_fee'
        ]);

        $response = $this->actingAs($this->user, 'api')
            ->postJson('/api/payments/send-invoice', [
                'payment_id' => $registrationPayment->id,
                'email' => 'arbianindra7@gmail.com'
            ]);

        $response->assertStatus(200);

        Mail::assertSent(PaymentInvoice::class, function ($mail) use ($registrationPayment) {
            return $mail->payment->id === $registrationPayment->id;
        });
    }
}
