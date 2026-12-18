<?php

namespace App\Http\Controllers;

use App\Actions\ConsumeInvitationAction;
use App\Actions\Fortify\CreateNewUser;
use App\Actions\UpdateCounselorCodeAction;
use App\Models\Code;
use App\Models\Invitation;
use App\Models\QuizInvitation;
use App\Models\Team;
use App\Models\User;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;
use Inertia\Response;
use Laravel\Fortify\Rules\Password;
use Laravel\Jetstream\Jetstream;
use Laravel\Nova\Testing\Browser\Pages\Update;

class AcceptInvitationController extends Controller
{
    protected ConsumeInvitationAction $consumeInvitationAction;
    protected UpdateCounselorCodeAction $updateCounselorCodeAction;

    public function __construct(
        ConsumeInvitationAction $consumeInvitationAction ,
        UpdateCounselorCodeAction $updateCounselorCodeAction
    )
    {
        $this->consumeInvitationAction = $consumeInvitationAction;
        $this->updateCounselorCodeAction = $updateCounselorCodeAction;
    }

    /**
     * @param Request $request
     * @return Response
     */
    public function acceptInvitation(Request $request): Response
    {
        $token = $request->get('invitation_token');
        $invitation = Invitation::where('invitation_token', $token)->firstOrFail();
        $email = $invitation->email;

        return Inertia::render('Auth/Register', [
            'email' => $email,
            'invitation' => $invitation
        ]);
    }

    public function store(Request $request)
    {
        Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => [
                'required',
            ],
            'password' => ['required', 'string', new Password, 'confirmed'],
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['required', 'accepted'] : '',
        ])->validate();

        // The role comes from the invitation, never from the request
        $invitation = Invitation::where('email', $request->input('email'))->first();
        if (is_null($invitation)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'email' => 'لا توجد دعوة لهذا البريد الإلكتروني',
            ]);
        }

        $user = User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'password' => Hash::make($request->input('password')),
            'role' => $invitation->role
        ]);

        // if the user is a team owner
        // Get team associate team id
        if (!is_null($invitation)) {
            if($user->role == 'team_owner'){
                $team = Team::where('id', $invitation->team_id)->first();
                $team->owner_id = $user->id;
                $user->team_id = $invitation->team_id;
                $user->save();
                $team->save();
            }
            // If the user is a counselor
            // Get team from invitation
            // Assign team to user
            if($user->role == 'counselor') {
                $team = Team::where('id', $invitation->team_id)->first();
                $user->team_id = $invitation->team_id;
                $user->save();
            }

            // If the user is a student
            // Get team from invitation
            // Get counselor from quiz invitation
            // Get quizes from quiz invitation
            // Assign team
            // Assign counselor
            // Assign quizes
            if ($user->role == 'student') {
                $team = Team::where('id', $invitation->team_id)->first();
                $user->team_id = $invitation->team_id;
                $user->save();
                $quizInvitation = QuizInvitation::where('email', $user->email)->first();
                if (!is_null($quizInvitation)) {
                    $user->counselor_id = $quizInvitation->counselor_id;
                    $user->save();

                    foreach ($quizInvitation->quizzes as $quiz) {
                        $user->availableQuizzes()->create([
                            'user_id' => $user->id,
                            'quiz_id' => $quiz->id,
                            'view_results' => $quizInvitation->view_results,
                            'counselor_id' => $quizInvitation->counselor_id
                        ]);
                    }
                }
            }
        }


        ($this->updateCounselorCodeAction)($user);
        Auth::login($user);
        sleep(1);
        if($user->role == 'counselor' || $user->role == 'team_owner') {
            return Inertia::location('/nova/resources/users');
        }

        return redirect('/');
    }
}
