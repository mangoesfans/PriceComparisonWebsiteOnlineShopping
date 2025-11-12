<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="{{ asset('css/profileStyle.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="container mt-4">
        <div class="row">
            <!-- Left Sidebar -->
            <div class="col-md-4">
                <div class="card text-center sidebar">
                    <div class="card-body">
                    <img src="{{ Auth::user()->profile_picture ? Storage::url(Auth::user()->profile_picture) : asset('images/profile.jpg') }}" class="rounded-circle mb-3 profile-picture" width="150" id="profilePicture">                        <h3>{{ Auth::user()->name }}</h3>
                        <p class="text-secondary">{{ Auth::user()->email }}</p>
                        
                        <!-- Camera Capture Button -->
                        <button type="button" class="btn btn-warning mb-2 w-100" data-bs-toggle="modal" data-bs-target="#cameraModal">
                            📷 Take Photo
                        </button>
                        
                        <a href="/" class="btn btn-primary mb-1 w-100">Dashboard</a>
                        <a href="/home" class="btn btn-info mb-1 w-100">Services</a>
                        <a href="/contactUs" class="btn btn-success mb-3 w-100">Contact</a>

                        <form action="/logout" method="POST" onsubmit="return confirmLogout()">
                            @csrf
                            <button type="submit" class="btn btn-danger w-100 mb-2">Logout</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right About Section -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <h2 class="mb-4">About Me</h2>

                        <div class="row mb-3">
                            <div class="col-sm-4 fw-bold">Full Name:</div>
                            <div class="col-sm-8">{{ Auth::user()->name ?? 'Not provided' }}</div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4 fw-bold">Email:</div>
                            <div class="col-sm-8">{{ Auth::user()->email ?? 'Not provided' }}</div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4 fw-bold">Phone:</div>
                            <div class="col-sm-8">{{ Auth::user()->phone ?? 'Not provided' }}</div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4 fw-bold">Address:</div>
                            <div class="col-sm-8">{{ Auth::user()->address ?? 'Not provided' }}</div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4 fw-bold">Gender:</div>
                            <div class="col-sm-8">{{ Auth::user()->gender ?? 'Not provided' }}</div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4 fw-bold">Birthday:</div>
                            <div class="col-sm-8">
                                @if(Auth::user()->birthday)
                                    {{ \Carbon\Carbon::parse(Auth::user()->birthday)->format('F j, Y') }}
                                @else
                                    Not provided
                                @endif
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-4 fw-bold">Bio:</div>
                            <div class="col-sm-8">{{ Auth::user()->bio ?? 'Not provided' }}</div>
                        </div>
                    </div>
                </div>
                <a href="/MyAccount/editProfile" class="btn btn-outline-dark w-100 mt-3">🖊️ Edit Profile</a>
            </div>
        </div>
    </div>

    <!-- Camera Modal -->
    <div class="modal fade" id="cameraModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Take Profile Picture</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <video id="video" width="100%" height="400" autoplay class="mb-3"></video>
                    <canvas id="canvas" width="400" height="400" style="display:none;"></canvas>
                    
                    <div class="d-flex justify-content-center gap-2">
                        <button id="captureBtn" class="btn btn-primary">Capture</button>
                        <button id="retakeBtn" class="btn btn-secondary" style="display:none;">Retake</button>
                        <button id="usePhotoBtn" class="btn btn-success" style="display:none;">Use This Photo</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Optional: JS for Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    function confirmLogout() {
        return confirm('Are you sure you want to logout?');
    }
    
    // Auto-dismiss alerts after 5 seconds
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);

    // Camera functionality
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const captureBtn = document.getElementById('captureBtn');
    const retakeBtn = document.getElementById('retakeBtn');
    const usePhotoBtn = document.getElementById('usePhotoBtn');
    const profilePicture = document.getElementById('profilePicture');
    let stream = null;

    // Start camera when modal is shown
    document.getElementById('cameraModal').addEventListener('shown.bs.modal', async function () {
        try {
            stream = await navigator.mediaDevices.getUserMedia({ 
                video: { 
                    width: { ideal: 400 },
                    height: { ideal: 400 }
                }, 
                audio: false 
            });
            video.srcObject = stream;
        } catch (error) {
            console.error('Error accessing camera:', error);
            alert('Unable to access camera. Please check permissions.');
        }
    });

    // Stop camera when modal is hidden
    document.getElementById('cameraModal').addEventListener('hidden.bs.modal', function () {
        if (stream) {
            stream.getTracks().forEach(track => track.stop());
        }
    });

    // Capture photo
    captureBtn.addEventListener('click', function() {
        const context = canvas.getContext('2d');
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        context.drawImage(video, 0, 0, canvas.width, canvas.height);
        
        // Show buttons for next steps
        captureBtn.style.display = 'none';
        retakeBtn.style.display = 'block';
        usePhotoBtn.style.display = 'block';
    });

    // Retake photo
    retakeBtn.addEventListener('click', function() {
        captureBtn.style.display = 'block';
        retakeBtn.style.display = 'none';
        usePhotoBtn.style.display = 'none';
    });

    // Use captured photo
    usePhotoBtn.addEventListener('click', function() {
        const dataUrl = canvas.toDataURL('image/png');
        profilePicture.src = dataUrl;
        
        // Save to server (you'll need to implement this)
        saveProfilePicture(dataUrl);
        
        // Close modal
        const modal = bootstrap.Modal.getInstance(document.getElementById('cameraModal'));
        modal.hide();
    });

    // Function to save profile picture to server
    function saveProfilePicture(dataUrl) {
        fetch('/MyAccount/updateProfilePicture', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ image: dataUrl })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Profile picture updated successfully!');
            } else {
                alert('Error updating profile picture.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error updating profile picture.');
        });
    }
    </script>
</body>
</html>