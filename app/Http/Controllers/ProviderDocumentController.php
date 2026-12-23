<?php

namespace App\Http\Controllers;

use App\Models\VendorUsers;
use Illuminate\Support\Facades\Auth;

/**
 * The provider's own documents (user, 23 Dec): the types the admin asks providers for (Documents, "Provider"), sent here or from
 * the app, and reviewed in the admin (Service providers > documents). Not the workers' documents (WorkersController::documents).
 */
class ProviderDocumentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $exist = VendorUsers::where('user_id', Auth::id())->first();
        abort_if(!$exist, 403);

        return view('documents.index')->with('providerId', $exist->uuid);
    }
}
