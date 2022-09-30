<?php

namespace App\Http\Controllers;

use App\Classes\CommonHelpers;
use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Models\PasswordReset;
use App\Models\User;
use App\Repositories\DeliveryRepository;
use App\Repositories\UserRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use SendGrid\Mail\Mail;
use Webklex\PDFMerger\Facades\PDFMergerFacade as PDFMerger;

class AuthController extends Controller
{
    /**
     * @var UserRepository
     */
    protected $user_repository;

    /**
     * AuthController constructor.
     * @param UserRepository $user_repository
     */
    public function __construct(UserRepository $user_repository)
    {
        $this->user_repository = $user_repository;
    }

    /**
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function getToken(Request $request): JsonResponse
    {
        try {
            $login = $request->validate([
                'email' => 'required|string',
                'password' => 'required|string',
            ]);

            if (!$token = Auth::attempt($login)) {
                return response()->json(['message' => 'Your email or password are incorrect.'], 403);
            }

            return $this->respondWithToken($token);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['message' => 'Your email or password are incorrect.'], 403);
        }
    }

    /**
     * @param ForgotPasswordRequest $request
     * @return JsonResponse
     */
    public function forgotPassword(ForgotPasswordRequest $request): JsonResponse
    {
        try {
            $user = User::query()->where('email', $request->input('email'))->first();
            if (!$user) {
                return response()->json(['message' => 'Success'], 200);
            }

            $reset_token = new PasswordReset();
            $reset_token->email = $request->input('email');
            $reset_token->generateToken();
            $reset_token->save();

            $email = new Mail();
            $email->setSubject("Customer Portal Password Reset");
            $email->addTo($user->email, $user->full_name);
            $email->setTemplateId('d-630980c559294eff8a059d546806ce2f');
            $email->addDynamicTemplateDatas([
                'firstName' => $user->full_name,
                'resetPasswordLink' => config('app.web_url') . '/auth/new-password?reset_hash=' . $reset_token->token
            ]);
            CommonHelpers::sendEmail($email);

            return response()->json(['message' => 'Success'], 200);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Forgot password error: ' . $e->getMessage());
            return response()->json('Unable to process request', 400);
        }
    }

    /**
     * @param ResetPasswordRequest $request
     * @return JsonResponse
     */
    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        $this->user_repository->resetPassword($request->input('token'), $request->input('password'));

        return response()->json(['message' => 'Success'], 200);
    }

    /**
     * Get the token array structure.
     *
     * @param  string $token
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function respondWithToken($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth()->factory()->getTTL() * 60
        ]);
    }

    public function test(Request $request): JsonResponse
    {
//        $oMerger = PDFMerger::init();
//        $oMerger->addString(file_get_contents('https://staging.fareye.co/img/2022-05-06/7175/custom_pdf_Shipping_Label_1651850949940_234806603_b77059a5-41dd-4aeb-811d-bd43731b567c.pdf'), 'all');
//        $oMerger->addString(file_get_contents('https://staging.fareye.co/img/2022-05-06/7175/custom_pdf_Shipping_Label_1651850949926_234806602_a753c6fd-fe13-4551-950d-c15d4adc6215.pdf'), 'all');
//        $oMerger->addString(file_get_contents('https://staging.fareye.co/img/2022-05-06/7175/custom_pdf_Shipping_Label_1651850949954_234806604_544b3301-6323-4e4f-842a-3595d866723f.pdf'), 'all');
//        $oMerger->addString(file_get_contents('https://staging.fareye.co/img/2022-05-06/7175/custom_pdf_Shipping_Label_1651849108490_234804439_10b2ad07-b62a-441c-bb44-1a8aeb0ca8a9.pdf'), 'all');
//        $oMerger->merge();
//        $oMerger->save(storage_path('test.pdf'));
//        return $oMerger->stream();

        return response()->json(auth()->user(), 200);
    }
}
