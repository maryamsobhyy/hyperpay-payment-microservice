<?php

namespace App\Http\Controllers;

use App\Models\HyperpayWebCheckout;
use App\Services\HyperPayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    /**
     * @var HyperPayService
     */
    protected $hyperPay;

    public function __construct(HyperPayService $hyperPay)
    {
        $this->hyperPay = $hyperPay;
    }

    /**
     * Start COPYandPAY flow: creates checkout server-side then renders widget.
     *
     * Query: amount (integer SAR, default config), channel=visa|mada (default visa)
     */
    public function showPaymentPage(Request $request)
    {
        $defaultChannel = (string) config('hyperpay_checkout.default_channel', 'visa');
        $channel = strtolower((string) $request->query('channel', $defaultChannel));
        if (! in_array($channel, ['visa', 'mada'], true)) {
            $channel = 'visa';
        }

        $amount = (int) $request->query(
            'amount',
            (int) config('hyperpay_checkout.default_amount', 100)
        );
        $amount = max(1, $amount);

        try {
            $session = $this->hyperPay->createCheckout($amount, $channel);
        } catch (\Throwable $e) {
            Log::warning('HyperPay createCheckout failed in showPaymentPage', [
                'message' => $e->getMessage(),
            ]);

            return response()->view('payments.result', [
                'success' => false,
                'result_code' => null,
                'description' => $e->getMessage(),
                'mapped' => 'failed',
                'billing_note' => null,
            ], 422);
        }

        session([
            'hyperpay_checkout_id' => $session['checkout_id'],
            'hyperpay_entity_id' => $session['entity_id'],
            'hyperpay_channel' => $channel,
        ]);

        HyperpayWebCheckout::query()->create([
            'checkout_id' => $session['checkout_id'],
            'merchant_transaction_id' => $session['merchant_transaction_id'],
            'entity_id' => $session['entity_id'],
            'channel' => $channel,
            'amount_sar_integer' => $amount,
            'currency' => (string) config('hyperpay_checkout.currency', 'SAR'),
            'create_response' => $session['raw'],
        ]);

        $checkoutId = $session['checkout_id'];

        return view('payments.payment', [
            'checkoutId' => $checkoutId,
            'widgetScriptSrc' => $this->hyperPay->checkoutWidgetsScriptUrl($checkoutId),
            'shopperResultUrl' => $this->hyperPay->shopperResultUrl(),
            'channel' => $channel,
            'amount' => $amount,
        ]);
    }

    /**
     * After WPWL submits / shopper returns from 3DS — verify GET /checkouts/{id}/payment.
     */
    public function paymentResult(Request $request)
    {
        $checkoutId = $this->extractCheckoutId($request);
        $entityId = (string) (session('hyperpay_entity_id') ?? '');
        $channel = (string) (session('hyperpay_channel') ?? '');

        $stored = $checkoutId !== ''
            ? HyperpayWebCheckout::query()->where('checkout_id', $checkoutId)->latest('id')->first()
            : null;

        if ($entityId === '' && $stored) {
            $entityId = (string) $stored->entity_id;
        }
        if ($channel === '' && $stored) {
            $channel = (string) $stored->channel;
        }

        if ($checkoutId === '' || $entityId === '') {
            return view('payments.result', [
                'success' => false,
                'result_code' => null,
                'description' => 'Checkout session expired or missing. Start again from /payment.',
                'mapped' => 'failed',
                'billing_note' => null,
            ]);
        }

        try {
            $resourcePathRaw = $request->input('resourcePath', $request->query('resourcePath'));
            $status = $this->hyperPay->getPaymentStatus(
                $checkoutId,
                $entityId,
                $resourcePathRaw ? (string) $resourcePathRaw : null
            );
        } catch (\Throwable $e) {
            Log::warning('HyperPay getPaymentStatus failed', [
                'checkout_id' => $checkoutId,
                'has_resource_path' => $request->filled('resourcePath'),
                'message' => $e->getMessage(),
            ]);

            return response()->view('payments.result', [
                'success' => false,
                'result_code' => null,
                'description' => $e->getMessage(),
                'mapped' => 'failed',
                'billing_note' => null,
            ], 422);
        }

        $code = $status['result_code'];

        HyperpayWebCheckout::query()->where('checkout_id', $checkoutId)->update([
            'result_code' => $code,
            'mapped_outcome' => $status['mapped'],
            'status_response' => $status['raw'],
        ]);

        $description = '';
        if (isset($status['raw']['result']['description'])) {
            $description = (string) $status['raw']['result']['description'];
        }

        /** @var string|null $code */
        $uiSuccess = is_string($code) && strpos($code, '000.') === 0;

        $billingNote = $this->madaReminderIfNeeded($channel !== '' ? $channel : 'visa');

        session()->forget(['hyperpay_checkout_id', 'hyperpay_entity_id', 'hyperpay_channel']);

        return view('payments.result', [
            'success' => $uiSuccess,
            'result_code' => $code,
            'description' => $description,
            'mapped' => $status['mapped'],
            'billing_note' => $billingNote,
        ]);
    }

    private function extractCheckoutId(Request $request): string
    {
        $id = $request->input('id', $request->query('id'));
        if ($id) {
            return (string) $id;
        }

        $resourcePath = $request->input('resourcePath', $request->query('resourcePath'));
        if ($resourcePath && preg_match('#/checkouts/([^/]+)#', (string) $resourcePath, $m)) {
            return $m[1];
        }

        return (string) (session('hyperpay_checkout_id') ?? '');
    }

    /**
     * MADA sandbox usually requires checkout created with the MADA entity id.
     */
    private function madaReminderIfNeeded(string $channel): ?string
    {
        if ($channel !== 'visa') {
            return null;
        }

        return 'If you tested a MADA card but checkout was started with channel=visa, recreate checkout with '
            . '?channel=mada&amount=… (same integer amount).';
    }
}
