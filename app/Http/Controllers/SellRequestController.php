<?php

namespace App\Http\Controllers;

use App\Models\SellBook;
use App\Models\SellRequest;
use App\Models\User;
use App\Services\SellBookService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SellRequestController extends Controller
{
    public function __construct(private SellBookService $sellBookService)
    {
    }

    public function requestForm(Request $request, string $id)
    {
        $userId = $request->session()->get('user_id');

        if (! $userId) {
            $request->session()->put('redirect_after_login', route('sell-books.request', ['id' => $id], false));

            return redirect()->route('login');
        }

        $sellBook = SellBook::with('owner')->find($id);

        if (! $sellBook) {
            return redirect()->route('sell-books.index');
        }

        if ($sellBook->owner_id === $userId) {
            return redirect()
                ->route('sell-books.show', ['id' => $sellBook->id])
                ->with('error', 'You cannot request to buy your own book.');
        }

        if ($sellBook->status !== 'available') {
            return redirect()
                ->route('sell-books.index')
                ->with('error', 'This book is currently locked or no longer available.');
        }

        $buyer = User::find($userId);

        if (! $buyer) {
            return redirect()->route('login');
        }

        return view('sell-books.request', [
            'seoTitle' => 'Request to Buy - ' . $sellBook->title,
            'seoDesc' => 'Lock this book and coordinate Cash on Delivery with the owner.',
            'sellBook' => $sellBook,
            'owner' => $sellBook->owner,
            'buyer' => $buyer,
        ]);
    }

    public function storeRequest(Request $request, string $id)
    {
        $userId = $request->session()->get('user_id');

        if (! $userId) {
            $request->session()->put('redirect_after_login', route('sell-books.request', ['id' => $id], false));

            return redirect()->route('login');
        }

        $buyer = User::find($userId);

        if (! $buyer) {
            return redirect()->route('login');
        }

        $validator = Validator::make($request->all(), [
            'buyer_phone' => ['required', 'string', 'min:6', 'max:30'],
            'message' => ['nullable', 'string', 'max:1000'],
        ], [
            'buyer_phone.required' => 'Your contact phone number is required so the owner can reach you.',
            'buyer_phone.min' => 'Please enter a valid contact phone number.',
        ]);

        if ($validator->fails()) {
            return back()->withInput()->withErrors($validator);
        }

        try {
            $sellRequest = $this->sellBookService->createBuyRequest(
                $id,
                $buyer,
                $request->input('buyer_phone'),
                (string) $request->input('message', ''),
            );
        } catch (\Throwable $e) {
            return redirect()
                ->route('sell-books.index')
                ->with('error', $e->getMessage() ?: 'Could not lock this book. It may have just been requested by someone else.');
        }

        return redirect()
            ->route('sell-requests.show', ['requestId' => $sellRequest->id])
            ->with('success', 'Book locked! Contact the owner below to complete Cash on Delivery.');
    }

    public function index(Request $request)
    {
        $userId = $request->session()->get('user_id');

        if (! $userId) {
            $request->session()->put('redirect_after_login', route('sell-requests.index', [], false));

            return redirect()->route('login');
        }

        $receivedRequests = SellRequest::query()
            ->with(['sellBook', 'buyer'])
            ->where('owner_id', $userId)
            ->orderByDesc('created_at')
            ->get();

        $sentRequests = SellRequest::query()
            ->with(['sellBook', 'owner'])
            ->where('buyer_id', $userId)
            ->orderByDesc('created_at')
            ->get();

        $mySellBooks = SellBook::query()
            ->with('activeRequest')
            ->where('owner_id', $userId)
            ->orderByDesc('created_at')
            ->get();

        return view('sell-requests.index', [
            'seoTitle' => 'Sell & Buy Requests - OpenShelf',
            'seoDesc' => 'Manage your books for sale, incoming buyer orders, and purchase requests.',
            'receivedRequests' => $receivedRequests,
            'sentRequests' => $sentRequests,
            'mySellBooks' => $mySellBooks,
        ]);
    }

    public function show(Request $request, string $requestId)
    {
        $userId = $request->session()->get('user_id');

        if (! $userId) {
            $request->session()->put('redirect_after_login', route('sell-requests.show', ['requestId' => $requestId], false));

            return redirect()->route('login');
        }

        $sellRequest = SellRequest::with(['sellBook', 'owner', 'buyer'])->find($requestId);

        if (! $sellRequest) {
            return redirect()
                ->route('sell-requests.index')
                ->with('error', 'Sell request not found.');
        }

        $isOwner = $sellRequest->owner_id === $userId;
        $isBuyer = $sellRequest->buyer_id === $userId;

        if (! $isOwner && ! $isBuyer) {
            abort(403, 'You do not have permission to view this request.');
        }

        return view('sell-requests.show', [
            'seoTitle' => 'Sell Request #' . $sellRequest->id . ' - OpenShelf',
            'seoDesc' => 'Coordinate Cash on Delivery book handover.',
            'sellRequest' => $sellRequest,
            'sellBook' => $sellRequest->sellBook,
            'owner' => $sellRequest->owner,
            'buyer' => $sellRequest->buyer,
            'isOwner' => $isOwner,
            'isBuyer' => $isBuyer,
        ]);
    }

    public function cancel(Request $request, string $requestId)
    {
        $userId = $request->session()->get('user_id');

        if (! $userId) {
            return redirect()->route('login');
        }

        $sellRequest = SellRequest::find($requestId);

        if (! $sellRequest) {
            return redirect()->route('sell-requests.index')->with('error', 'Sell request not found.');
        }

        $reason = (string) $request->input('cancel_reason', '');
        $ok = $this->sellBookService->cancelRequest($sellRequest, $userId, $reason);

        return redirect()
            ->route('sell-requests.show', ['requestId' => $requestId])
            ->with(
                $ok ? 'success' : 'error',
                $ok
                    ? 'Request cancelled. The book is now unlocked and available for others to buy.'
                    : 'Unable to cancel this request.',
            );
    }

    public function complete(Request $request, string $requestId)
    {
        $userId = $request->session()->get('user_id');

        if (! $userId) {
            return redirect()->route('login');
        }

        $sellRequest = SellRequest::find($requestId);

        if (! $sellRequest) {
            return redirect()->route('sell-requests.index')->with('error', 'Sell request not found.');
        }

        $ok = $this->sellBookService->completeSale($sellRequest, $userId);

        return redirect()
            ->route('sell-requests.show', ['requestId' => $requestId])
            ->with(
                $ok ? 'success' : 'error',
                $ok
                    ? 'Book marked as sold! Thank you for using OpenShelf.'
                    : 'Unable to complete this sale.',
            );
    }
}
