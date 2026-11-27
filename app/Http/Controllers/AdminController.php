<?php

namespace App\Http\Controllers;

use App\Models\BikeReview;
use App\Models\BikeStory;
use App\Models\NewsletterSubscriber;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        return view('admin.index', [
            'pending' => BikeReview::where('status', 'under_review')->count(),
            'published' => BikeReview::where('status', 'published')->count(),
            'rejected' => BikeReview::where('status', 'rejected')->count(),
            'users' => User::where('role', 'user')->count(),
            'admins' => User::where('role', 'admin')->count(),
            'subscribers' => NewsletterSubscriber::count(),
            'storiesLive' => BikeStory::where('status', 'live')->count(),
            'storiesDown' => BikeStory::where('status', 'taken_down')->count(),
            'latest' => BikeReview::with('user')->latest()->take(8)->get(),
            'pendingCount' => BikeReview::where('status', 'under_review')->count(),
        ]);
    }

    public function moderation(): View
    {
        $reviews = BikeReview::with('user')
            ->where('status', 'under_review')
            ->latest()
            ->paginate(12);

        return view('admin.moderation', [
            'reviews' => $reviews,
            'pendingCount' => $reviews->total(),
        ]);
    }

    public function reviews(Request $request): View
    {
        $status = $request->string('status')->toString();

        $query = BikeReview::with('user')->latest();

        if (in_array($status, ['under_review', 'published', 'rejected'], true)) {
            $query->where('status', $status);
        }

        return view('admin.reviews', [
            'reviews' => $query->paginate(15)->withQueryString(),
            'status' => $status,
            'pendingCount' => BikeReview::where('status', 'under_review')->count(),
        ]);
    }

    public function updateStatus(Request $request, BikeReview $review): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:published,rejected,under_review'],
        ]);

        $review->update(['status' => $data['status']]);

        return back()->with('success', 'Review status updated to '.$data['status'].'.');
    }

    public function accounts(Request $request): View
    {
        $role = $request->string('role')->toString();

        $query = User::withCount('bikeReviews')->latest();

        if (in_array($role, ['admin', 'user'], true)) {
            $query->where('role', $role);
        }

        return view('admin.accounts', [
            'accounts' => $query->paginate(20)->withQueryString(),
            'role' => $role,
            'pendingCount' => BikeReview::where('status', 'under_review')->count(),
        ]);
    }

    public function createAccount(): View
    {
        return view('admin.account-create', [
            'pendingCount' => BikeReview::where('status', 'under_review')->count(),
        ]);
    }

    public function storeAccount(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'max:64', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => ['required', Rule::in(['admin', 'user'])],
        ]);

        $email = strtolower($data['email']);
        $role = $data['role'];

        if (User::where('email', $email)->where('role', $role)->exists()) {
            return back()->withErrors([
                'email' => 'An '.$role.' account with this email already exists.',
            ])->withInput();
        }

        User::create([
            'name' => $data['name'],
            'username' => strtolower($data['username']),
            'email' => $email,
            'password' => $data['password'], // hashed cast on User model
            'role' => $role,
        ]);

        $label = $role === 'admin' ? 'Admin' : 'Rider';

        return redirect()
            ->route('admin.accounts', ['role' => $role])
            ->with('success', $label.' account created successfully.');
    }

    public function updateRole(Request $request, User $account): RedirectResponse
    {
        if ($account->id === $request->user()->id) {
            return back()->withErrors(['role' => 'You cannot change your own role.']);
        }

        $data = $request->validate([
            'role' => ['required', Rule::in(['admin', 'user'])],
        ]);

        if (
            $account->role === 'admin'
            && $data['role'] === 'user'
            && User::where('role', 'admin')->count() <= 1
        ) {
            return back()->withErrors(['role' => 'At least one admin account is required.']);
        }

        if (User::where('email', $account->email)->where('role', $data['role'])->where('id', '!=', $account->id)->exists()) {
            return back()->withErrors([
                'role' => 'Another '.$data['role'].' account already uses this email.',
            ]);
        }

        $account->update(['role' => $data['role']]);

        return back()->with('success', '@'.$account->username.' is now a '.$data['role'].'.');
    }

    public function newsletter(): View
    {
        return view('admin.newsletter', [
            'subscribers' => NewsletterSubscriber::latest()->paginate(30),
            'pendingCount' => BikeReview::where('status', 'under_review')->count(),
        ]);
    }

    public function stories(Request $request): View
    {
        $status = $request->string('status')->toString();

        $query = BikeStory::with('user')->latest();
        if (in_array($status, ['live', 'taken_down'], true)) {
            $query->where('status', $status);
        }

        return view('admin.stories', [
            'stories' => $query->paginate(20)->withQueryString(),
            'status' => $status,
            'pendingCount' => BikeReview::where('status', 'under_review')->count(),
        ]);
    }

    public function updateStoryStatus(Request $request, BikeStory $story): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:live,taken_down'],
        ]);

        $story->update(['status' => $data['status']]);

        $label = $data['status'] === 'taken_down' ? 'taken down' : 'restored to live';

        return back()->with('success', 'Story '.$label.'.');
    }
}
