<!DOCTYPE html>
<html>
<head>
    <title>Video Call Simulation</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-8">
        <h1 class="text-3xl font-bold mb-8 text-center">Video Call Simulation</h1>
        
        <!-- Video Container -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- Local Video -->
            <div class="relative">
                <div class="bg-gray-900 rounded-lg overflow-hidden aspect-video">
                    <video id="localVideo" autoplay muted class="w-full h-full object-cover"></video>
                    <div class="absolute bottom-4 left-4 bg-black bg-opacity-50 text-white px-3 py-1 rounded">
                        You (Local)
                    </div>
                </div>
            </div>
            
            <!-- Remote Video -->
            <div class="relative">
                <div class="bg-gray-900 rounded-lg overflow-hidden aspect-video">
                    <div id="remoteVideo" class="w-full h-full flex items-center justify-center text-white text-2xl">
                        Remote User
                    </div>
                    <div class="absolute bottom-4 left-4 bg-black bg-opacity-50 text-white px-3 py-1 rounded">
                        Remote User
                    </div>
                </div>
            </div>
        </div>

        <!-- Controls -->
        <div class="flex justify-center space-x-4 mb-6">
            <button id="startLocal" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-full">
                Start Local Camera
            </button>
            <button id="stopLocal" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-full">
                Stop Local Camera
            </button>
            <button id="simulateRemote" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-full">
                Simulate Remote User
            </button>
            <button id="resetRemote" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-full">
                Reset Remote
            </button>
        </div>

        <!-- Status -->
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-semibold mb-4">Simulation Status</h2>
            <div id="status" class="text-gray-600">
                Ready to test video call simulation
            </div>
        </div>

        <!-- Testing Instructions -->
        <div class="mt-8 bg-blue-50 p-6 rounded-lg">
            <h2 class="text-xl font-semibold mb-4">Testing Instructions</h2>
            <div class="space-y-4 text-sm">
                <div>
                    <p class="font-semibold text-blue-800">Method 1: Mobile + PC (Recommended)</p>
                    <ul class="list-disc list-inside ml-4 space-y-1 text-blue-700">
                        <li>Open this page on your PC (one user)</li>
                        <li>Open this page on your mobile phone (another user)</li>
                        <li>Each device can access its own camera</li>
                        <li>Test the full video call experience</li>
                    </ul>
                </div>
                
                <div>
                    <p class="font-semibold text-green-800">Method 2: Camera Simulation</p>
                    <ul class="list-disc list-inside ml-4 space-y-1 text-green-700">
                        <li>Click "Start Local Camera" to test your camera</li>
                        <li>Click "Simulate Remote User" to see remote video</li>
                        <li>Test the interface and controls</li>
                        <li>Verify the video call UI works properly</li>
                    </ul>
                </div>
                
                <div>
                    <p class="font-semibold text-purple-800">Method 3: Screen Recording</p>
                    <ul class="list-disc list-inside ml-4 space-y-1 text-purple-700">
                        <li>Record your screen while testing</li>
                        <li>Show the video call interface in action</li>
                        <li>Demonstrate the functionality to others</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script>
        let localStream = null;

        document.getElementById('startLocal').addEventListener('click', async () => {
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
                document.getElementById('status').innerHTML = 
                    '<span class="text-green-600">✓ Local camera started successfully!</span>';
                    
            } catch (error) {
                document.getElementById('status').innerHTML = 
                    '<span class="text-red-600">✗ Error: ' + error.message + '</span>';
            }
        });

        document.getElementById('stopLocal').addEventListener('click', () => {
            if (localStream) {
                localStream.getTracks().forEach(track => track.stop());
                document.getElementById('localVideo').srcObject = null;
                document.getElementById('status').innerHTML = 
                    '<span class="text-gray-600">Local camera stopped</span>';
            }
        });

        document.getElementById('simulateRemote').addEventListener('click', () => {
            const remoteVideo = document.getElementById('remoteVideo');
            remoteVideo.style.background = 'linear-gradient(45deg, #667eea 0%, #764ba2 100%)';
            remoteVideo.innerHTML = '<div class="flex items-center justify-center h-full text-white text-2xl">Remote User Connected</div>';
            document.getElementById('status').innerHTML = 
                '<span class="text-blue-600">✓ Remote user simulation started</span>';
        });

        document.getElementById('resetRemote').addEventListener('click', () => {
            const remoteVideo = document.getElementById('remoteVideo');
            remoteVideo.style.background = '';
            remoteVideo.innerHTML = 'Remote User';
            document.getElementById('status').innerHTML = 
                '<span class="text-gray-600">Remote user simulation reset</span>';
        });
    </script>
</body>
</html>
