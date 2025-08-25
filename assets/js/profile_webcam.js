document.addEventListener('DOMContentLoaded', () => {


    const startWebcamButton = document.getElementById('startWebcam');
    const webcamModal = document.getElementById('webcamModal');
    const closeWebcamButton = document.getElementById('closeWebcam');
    const webcam = document.getElementById('webcam');
    const canvas = document.getElementById('capturedImage');
    const captureButton = document.getElementById('captureButton');
    const retakeButton = document.getElementById('retakeButton');
    const submitButton = document.getElementById('submitButton');

    const flipButton = document.getElementById('flipButton');
    const rotateButton = document.getElementById('rotateButton');

    let flipHorizontal = false;
    let rotationAngle = 0;

    let stream;

    // Open Webcam Modal
    startWebcamButton.addEventListener('click', async () => {
        console.log("test");
        webcamModal.classList.remove('hidden');
        canvas.hidden = true;
        webcam.hidden = false;

        stream = await navigator.mediaDevices.getUserMedia({ video: true });
        webcam.srcObject = stream;
    });

    // Close Webcam Modal
    closeWebcamButton.addEventListener('click', () => {
        webcamModal.classList.add('hidden');
        if (stream) {
            stream.getTracks().forEach(track => track.stop());
        }
    });

    // Capture Image
    captureButton.addEventListener('click', () => {
        const context = canvas.getContext('2d');
        canvas.width = webcam.videoWidth;
        canvas.height = webcam.videoHeight;
        context.drawImage(webcam, 0, 0, canvas.width, canvas.height);

        webcam.hidden = true;
        canvas.hidden = false;
        captureButton.classList.add('hidden');
        retakeButton.classList.remove('hidden');
        submitButton.classList.remove('hidden');
        flipButton.classList.remove('hidden');
        rotateButton.classList.remove('hidden');
    });

    // Retake Image
    retakeButton.addEventListener('click', () => {
        webcam.hidden = false;
        canvas.hidden = true;
        captureButton.classList.remove('hidden');
        retakeButton.classList.add('hidden');
        submitButton.classList.add('hidden');
        flipButton.classList.add('hidden');
        rotateButton.classList.add('hidden');
    });


    // Flip Image
    flipButton.addEventListener('click', () => {
        const context = canvas.getContext('2d');
        flipHorizontal = !flipHorizontal;
        context.save();
        context.clearRect(0, 0, canvas.width, canvas.height);
        context.translate(flipHorizontal ? canvas.width : 0, 0);
        context.scale(flipHorizontal ? -1 : 1, 1);
        context.drawImage(webcam, 0, 0, canvas.width, canvas.height);
        context.restore();
    });

    // Rotate Image
    rotateButton.addEventListener('click', () => {
        const context = canvas.getContext('2d');
        rotationAngle = (rotationAngle + 90) % 360;
        const width = canvas.width;
        const height = canvas.height;

        // Adjust canvas size for rotation
        canvas.width = rotationAngle % 180 === 0 ? width : height;
        canvas.height = rotationAngle % 180 === 0 ? height : width;

        context.clearRect(0, 0, canvas.width, canvas.height);
        context.save();
        context.translate(canvas.width / 2, canvas.height / 2);
        context.rotate((rotationAngle * Math.PI) / 180);
        context.drawImage(webcam, -width / 2, -height / 2, width, height);
        context.restore();
    });

    // Submit Image
    submitButton.addEventListener('click', () => {
        const imageData = canvas.toDataURL('image/png');
        console.log(imageData); // Replace with your submission logic



        webcamModal.classList.add('hidden');


        // Stop the webcam stream
        if (stream) {
            stream.getTracks().forEach(track => track.stop());
        }

        // Send the image to the server using AJAX
        fetch('/controllers/webcamProfilePicController.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ webcamImage: imageData }),
        })
            .then((response) => response.json())
            .then((data) => {
                if (data.success) {
                    alert('Profile picture updated successfully!');
                    // Update the profile picture display dynamically
                    document.querySelector('.profile-pic-display').src = data.filePath;
                } else {
                    alert(data.error || 'An error occurred. Please try again.');
                }
            })
            .catch((error) => {
                console.error('Error:', error);
                alert('Failed to upload the profile picture.');
            });

    });

});