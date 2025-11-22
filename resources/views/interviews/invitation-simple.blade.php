<!DOCTYPE html>
<html>
<head>
    <title>Interview Invitation</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="text-center mb-8">
                        <h1 class="text-3xl font-bold text-gray-900 mb-4">
                            Interview Invitation
                        </h1>
                        <p class="text-lg text-gray-600">
                            You have been invited to participate in a mock interview
                        </p>
                    </div>

                    <div class="bg-blue-50 p-6 rounded-lg mb-8">
                        <h2 class="text-xl font-semibold mb-4">Interview Details</h2>
                        <div class="space-y-3">
                            <div>
                                <span class="font-medium">Interview Field:</span>
                                <span class="ml-2">{{ $invitation->interview->interviewField->name }}</span>
                            </div>
                            <div>
                                <span class="font-medium">Interviewer:</span>
                                <span class="ml-2">{{ $invitation->inviter->name }}</span>
                            </div>
                            <div>
                                <span class="font-medium">Scheduled for:</span>
                                <span class="ml-2">
                                    @if($invitation->interview->scheduled_at)
                                        {{ $invitation->interview->scheduled_at->format('M d, Y \a\t g:i A') }}
                                    @else
                                        Flexible timing
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-yellow-50 p-4 rounded-lg mb-8">
                        <p class="text-sm text-yellow-800">
                            <strong>Note:</strong> This invitation will expire on 
                            {{ $invitation->expires_at->format('M d, Y \a\t g:i A') }}
                        </p>
                    </div>

                    @if(auth()->check())
                        @if(auth()->id() === $invitation->invitee_id)
                            <!-- Invitee Actions -->
                            <div class="flex justify-center space-x-4">
                                <form method="POST" action="{{ route('invitations.accept', $invitation->token) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-lg font-semibold">
                                        Accept Interview
                                    </button>
                                </form>
                                
                                <form method="POST" action="{{ route('invitations.decline', $invitation->token) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-8 py-3 rounded-lg font-semibold">
                                        Decline Interview
                                    </button>
                                </form>
                            </div>
                        @elseif(auth()->id() === $invitation->inviter_id)
                            <!-- Interviewer Actions -->
                            <div class="text-center">
                                <p class="text-gray-600 mb-4">
                                    This is your interview invitation. You can share this link with the candidate.
                                </p>
                                <div class="flex justify-center space-x-4">
                                    <a href="{{ route('interviews.show', $invitation->interview) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-semibold">
                                        View Interview Details
                                    </a>
                                    @if($invitation->interview->status === 'pending')
                                        <a href="{{ route('interviews.video-call', $invitation->interview) }}" class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-lg font-semibold">
                                            Start Interview
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @else
                            <!-- Unauthorized User -->
                            <div class="text-center">
                                <p class="text-red-600 mb-4">
                                    This invitation is not for you.
                                </p>
                                <a href="{{ route('dashboard') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-8 py-3 rounded-lg font-semibold">
                                    Go to Dashboard
                                </a>
                            </div>
                        @endif
                    @else
                        <!-- Unauthenticated User -->
                        <div class="text-center">
                            <p class="text-gray-600 mb-4">
                                Please login to accept or decline this interview invitation.
                            </p>
                            <div class="flex justify-center space-x-4">
                                <a href="{{ route('login') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-semibold">
                                    Login to Continue
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</body>
</html>
