from PIL import Image
from pathlib import Path

images = [
    ("public/images/profile.jpg", "public/images/profile.webp", (400, 400)),
    ("public/optimized/akv-chatbot.png", "public/optimized/akv-chatbot.webp", (120, 110)),
]

for source, destination, size in images:
    image = Image.open(source).convert("RGB")
    image.thumbnail(size, Image.Resampling.LANCZOS)

    image.save(destination, "WEBP", quality=85, method=6)

    print(f"Optimized: {destination}")