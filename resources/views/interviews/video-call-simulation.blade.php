<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <title>Video Call Lab - {{ config('app.name', 'Laurin') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#4c1d95">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans text-slate-900 antialiased">
    <main class="laurin-shell">
        <div class="laurin-page">
            <header class="mb-6 laurin-card rounded-[2rem] p-5 sm:p-6">
                <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                    <div>
                        <p class="laurin-kicker">Video lab</p>
                        <h1 class="mt-3 font-display text-4xl font-bold text-slate-950 sm:text-5xl">Camera preview</h1>
                        <p class="mt-2 max-w-2xl text-sm font-semibold leading-6 text-slate-500">
                            Test local media access and preview the same live-room frame styling used in real interviews.
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ route('dashboard') }}" class="laurin-ghost !min-h-11">Dashboard</a>
                        <div id="status" role="status" aria-live="polite" class="laurin-chip laurin-chip--slate min-h-11 w-fit px-4">
                            Ready
                        </div>
                    </div>
                </div>
            </header>

            <section class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_22rem]">
                <div class="laurin-live-stage p-5 sm:p-6">
                    <div class="laurin-live-surface">
                        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-xs font-black uppercase tracking-[0.24em] text-violet-200">Preview stage</p>
                                <h2 class="mt-2 font-display text-3xl font-bold text-white">Local and remote frames</h2>
                            </div>
                            <span class="laurin-chip laurin-chip--glass w-fit">
                                Simulation
                            </span>
                        </div>

                        <div class="grid gap-6 lg:grid-cols-2">
                            <div class="laurin-video-frame">
                                <video id="localVideo" autoplay muted class="h-full w-full object-cover"></video>
                                <div class="laurin-video-label">
                                    <p class="text-sm font-black">You</p>
                                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-violet-200">Local camera</p>
                                </div>
                            </div>

                            <div class="laurin-video-frame">
                                <div id="remoteVideo" class="flex h-full w-full items-center justify-center p-6 text-center font-display text-2xl font-bold text-white/90">
                                    Remote preview
                                </div>
                                <div class="laurin-video-label">
                                    <p class="text-sm font-black">Remote</p>
                                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-emerald-200">Simulated participant</p>
                                </div>
                            </div>
                        </div>

                        <div class="laurin-glass-tile mt-6 p-4">
                            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                                <button id="startLocal" type="button" class="laurin-action">
                                    Start local camera
                                </button>
                                <button id="stopLocal" type="button" disabled class="laurin-danger">
                                    Stop local camera
                                </button>
                                <button id="simulateRemote" type="button" class="laurin-action">
                                    Simulate remote user
                                </button>
                                <button id="resetRemote" type="button" class="laurin-ghost">
                                    Reset remote
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <aside class="space-y-6">
                    <div class="laurin-card rounded-[2rem] p-6">
                        <p class="laurin-kicker">Readiness</p>
                        <h2 class="mt-3 font-display text-2xl font-bold text-slate-950">Room checks</h2>
                        <div class="mt-5 grid gap-3">
                            @foreach([
                                ['label' => 'Camera', 'value' => 'Permission prompt ready'],
                                ['label' => 'Audio', 'value' => 'Microphone requested with video'],
                                ['label' => 'Fallback', 'value' => 'Remote frame simulation included'],
                            ] as $check)
                                <div class="laurin-tile rounded-3xl p-4">
                                    <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-400">{{ $check['label'] }}</p>
                                    <p class="mt-2 text-sm font-bold leading-6 text-slate-700">{{ $check['value'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="laurin-panel rounded-[2rem] p-6">
                        <p class="text-xs font-black uppercase tracking-[0.22em] text-violet-600">Usage</p>
                        <p class="mt-3 text-sm font-semibold leading-6 text-slate-600">
                            Use this lab before a live interview to confirm browser permissions, camera framing, and fallback visuals without joining a real room.
                        </p>
                    </div>
                </aside>
            </section>
        </div>
    </main>

    <script>
        let localStream = null;
        const status = document.getElementById('status');
        const startLocalButton = document.getElementById('startLocal');
        const stopLocalButton = document.getElementById('stopLocal');

        const setStatus = (message, tone = 'neutral') => {
            const tones = {
                neutral: 'laurin-chip laurin-chip--slate min-h-11 w-fit px-4',
                success: 'laurin-chip laurin-chip--emerald min-h-11 w-fit px-4',
                danger: 'laurin-chip laurin-chip--red min-h-11 w-fit px-4',
                accent: 'laurin-chip laurin-chip--violet min-h-11 w-fit px-4',
            };

            status.className = tones[tone] || tones.neutral;
            status.textContent = message;
        };

        const setLocalCameraState = (isActive) => {
            startLocalButton.disabled = isActive;
            stopLocalButton.disabled = !isActive;
            startLocalButton.setAttribute('aria-disabled', String(isActive));
            stopLocalButton.setAttribute('aria-disabled', String(!isActive));
        };

        startLocalButton.addEventListener('click', async () => {
            startLocalButton.disabled = true;
            setStatus('Requesting camera access...', 'accent');

            try {
                localStream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        width: { ideal: 1280 },
                        height: { ideal: 720 },
                        facingMode: 'user'
                    },
                    audio: true
                });

                document.getElementById('localVideo').srcObject = localStream;
                setStatus('Local camera active', 'success');
                setLocalCameraState(true);
            } catch (error) {
                setStatus('Camera error: ' + error.message, 'danger');
                setLocalCameraState(false);
            }
        });

        stopLocalButton.addEventListener('click', () => {
            if (localStream) {
                localStream.getTracks().forEach(track => track.stop());
                localStream = null;
                document.getElementById('localVideo').srcObject = null;
                setStatus('Local camera stopped');
                setLocalCameraState(false);
            }
        });

        document.getElementById('simulateRemote').addEventListener('click', () => {
            const remoteVideo = document.getElementById('remoteVideo');
            remoteVideo.style.background = 'linear-gradient(135deg, #0f172a 0%, #7c3aed 52%, #14b8a6 100%)';
            remoteVideo.innerHTML = '<div class="flex h-full items-center justify-center text-2xl font-bold text-white">Remote user connected</div>';
            setStatus('Remote preview active', 'accent');
        });

        document.getElementById('resetRemote').addEventListener('click', () => {
            const remoteVideo = document.getElementById('remoteVideo');
            remoteVideo.style.background = '';
            remoteVideo.innerHTML = 'Remote preview';
            setStatus('Remote preview reset');
        });
    </script>
</body>
</html>
