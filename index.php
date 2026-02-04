!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Photo Frame Upload</title>
<style>
  body {
    font-family: Arial, sans-serif;
    text-align: center;
    margin-top: 30px;
  }
  canvas {
    border: 1px solid #ccc;
    margin-top: 20px;
  }
</style>
</head>
<body>

<h2>Upload Your Photo</h2>

<input type="file" id="upload" accept="image/*">
<br><br>
<button id="download">Download Image</button>

<br><br>
<canvas id="canvas" width="800" height="800"></canvas>

<script>
const canvas = document.getElementById("canvas");
const ctx = canvas.getContext("2d");

const frameImage = new Image();
frameImage.src = "frame.png"; // Canva exported image

// predefined photo area (adjust these values)
const photoX = 200;
const photoY = 250;
const photoWidth = 400;
const photoHeight = 400;

// draw frame once loaded
frameImage.onload = () => {
  ctx.drawImage(frameImage, 0, 0, canvas.width, canvas.height);
};

document.getElementById("upload").addEventListener("change", function(e) {
  const file = e.target.files[0];
  if (!file) return;

  const userImage = new Image();
  userImage.onload = () => {
    ctx.clearRect(0, 0, canvas.width, canvas.height);

    // draw user photo first
    ctx.drawImage(
      userImage,
      photoX,
      photoY,
      photoWidth,
      photoHeight
    );

    // draw frame on top
    ctx.drawImage(frameImage, 0, 0, canvas.width, canvas.height);
  };

  userImage.src = URL.createObjectURL(file);
});

document.getElementById("download").addEventListener("click", () => {
  const link = document.createElement("a");
  link.download = "final-image.png";
  link.href = canvas.toDataURL("image/png");
  link.click();
});
</script>

</body>
</html>
<input type="file" id="upload" accept="image/*">
<button id="download">Download</button>
<canvas id="canvas" width="800" height="800"></canvas>

<script src="script.js"></script>
