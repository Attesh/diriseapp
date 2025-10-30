<?php

namespace App\Http\Controllers\Api\V2;

use App\Models\Contact;
use App\Rules\Recaptcha;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use App\Mail\ContactUsQueryEmailNotification;

class ContactController extends Controller
{

    public function contact(Request $request){

        $messages = array(
            'name.required' => translate('Name is required.'),
            'email.required' => translate('Email is required.'),
            'email.email' => translate('Email must be a valid email address.'),
            'message.required' => translate('Message is required.'),
        );

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => ['required', 'email'],
            'message' => 'required',
            'g-recaptcha-response' => [
                Rule::when(get_setting('google_recaptcha') == 1, ['required', new Recaptcha()], ['sometimes'])
            ]
        ], $messages);

        if ($validator->fails()) {
            return response()->json([
                'result' => false,
                'message' => $validator->errors()->all() ? implode(', ', $validator->errors()->all()) : null
            ]);
            exit();
        }

        $contact = new Contact();
        $contact->name = $request->name;
        $contact->email = $request->email;
        $contact->phone = $request->phone ?? null;
        $contact->message = $request->message;
        $contact->save();

        $array['view'] = 'emails.contacts';
        $array['subject'] = translate('Contact Us Query');
        $array['name'] = $request->name;
        $array['email'] = $request->email;
        $array['phone'] = $request->phone ?? '';
        $array['message'] = translate($request->message);

        try {
            Mail::to('info@diriseapp.com')->queue(new ContactUsQueryEmailNotification($array));
        } catch (\Exception $e) {}

        return response()->json([
            'result' => true,
            'message' => 'Thank you for contacting us! We’ve received your inquiry and will get back to you shortly.'
        ]);

    }

}
