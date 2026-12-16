<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\Cms\Subscriber\NewsletterRequest;
use App\Models\Cms\Subscriber;
use App\Models\Cms\Email;


class SubscribeController extends Controller
{
    public function post(NewsletterRequest $request)
    {
        $validated = $request->validated();

        // Maybe you need more validation rules???
        $subscriber = Subscriber::create([
            'email' => $validated['email'],
            'hash' => md5($validated['email']),
        ]);

        $locale = $request->segment(1);

        // Send a confirmation email to the subscriber. 
        Email::sendEmail('subscriber-verify', $subscriber, $locale);

        return redirect()->back()->with('success', __('messages.email.subscribe_success'));
    }

    public function verify(string $locale, string $hash)
    {
        $subscriber = Subscriber::where('hash', $hash)->firstOrFail();

        $subscriber->update([
            'hash' => null,
            'verified_at' => now()
        ]);

        // Display success message. Make sure a newsletter page does exist (ie: newsletter.blade.php).
        return redirect('/'.$locale.'/newsletter')->with('success', __('messages.email.email_verification_success'));
    }

    public function unsubscribe(Request $request)
    {
        $subscriber = Subscriber::where('email', $request->input('email'))->first();

        if ($subscriber) {
            // Remove the email from table.
            $subscriber->delete();
        }
        else {
            // Inform the user that the email was not found.
            return redirect()->back()->withInput()->withErrors([ __('messages.email.email_not_found')]);
        }

        return redirect()->back()->with('success', __('messages.email.unsubscribe_success'));
    }
}
