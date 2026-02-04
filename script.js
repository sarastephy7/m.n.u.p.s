const canvas = document.getElementById("canvas");
const ctx = canvas.getContext("2d");

const uploadInput = document.getElementById("upload");
const downloadBtn = document.getElementById("download");

const frameImage = new Image();
frameImage.src = "frame.png"; // your Canva exported image

// 🔧 CHANGE THESE VALUES based on your Canva placeholder
const photoArea = {
  x: 200,
  y: 250,
  width: 400,
  height: 400
};

// Draw frame when page loads
frameImage.onload = () => {
  ctx.drawImage(frameImage, 0, 0, canvas.width, canvas.height);
};

// Handle image upload
uploadInput.addEventListener("change", function () {
  const file = this.files[0];
  if (!file) return;

  const userImage = new Image();
  userImage.onload = () => {
    ctx.clearRect(0, 0, canvas.width, canvas.height);

    // Draw user photo
    ctx.drawImage(
      userImage,
      photoArea.x,
      photoArea.y,
      photoArea.width,
      photoArea.height
    );

    // Draw frame on top
    ctx.drawImage(frameImage, 0, 0, canvas.width, canvas.height);
  };

  userImage.src = URL.createObjectURL(file);
});

// Download final image
downloadBtn.addEventListener("click", () => {
  const link = document.createElement("a");
  link.download = "final-image.png";
  link.href = canvas.toDataURL("image/png");
  link.click();
});
