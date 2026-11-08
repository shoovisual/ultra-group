<?php

namespace App\Http\Controllers;

use App\Models\QuoteRequest;
use App\Support\QuotationPdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;
use Throwable;

class QuotationController extends Controller
{
    /** Client-facing quotation, reached through a signed link in the email. */
    public function show(QuoteRequest $quote): View
    {
        abort_unless($quote->isPriced(), 404);

        $quote->load('items');

        return view('quotation', [
            'quote' => $quote,
            'pdfUrl' => URL::signedRoute('quotation.pdf', ['quote' => $quote]),
        ]);
    }

    public function pdf(QuoteRequest $quote): Response|RedirectResponse
    {
        abort_unless($quote->isPriced(), 404);

        try {
            return QuotationPdf::stream($quote);
        } catch (Throwable $exception) {
            report($exception);

            return redirect()->to(URL::signedRoute('quotation.show', ['quote' => $quote]))->withErrors(['pdf' => 'The PDF could not be created. Please try again.']);
        }
    }
}
