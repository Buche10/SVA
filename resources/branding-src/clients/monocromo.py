import sys
import numpy as np
from PIL import Image

NAVY = (0x1e, 0x2b, 0x45)
SRC = sys.argv[1]
OUT = sys.argv[2]

def alpha_channel(name, im):
    a = np.asarray(im.convert('RGBA')).astype(float)
    r, g, b, al = a[..., 0], a[..., 1], a[..., 2], a[..., 3] / 255
    if name in ('sac', 'chimg'):
        # Logo claro (blanco, amarillo, rojo) sobre azul: el canal rojo separa bien.
        alpha = np.clip((r - 70) / 150, 0, 1)
    elif name == 'menntun':
        # Cian y blanco sobre azul: el canal verde separa bien.
        alpha = np.clip((g - 95) / 65, 0, 1)
    elif name == 'cebi':
        # Logo oscuro sobre blanco: la oscuridad es la opacidad.
        lum = 0.299 * r + 0.587 * g + 0.114 * b
        alpha = np.clip((235 - lum) / 180, 0, 1)
    else:
        alpha = np.ones_like(r)
    return alpha * al

for name in ['sac', 'chimg', 'menntun', 'cebi', 'el-sagrario']:
    im = Image.open(f'{SRC}/{name}.png')
    alpha = alpha_channel(name, im)
    h, w = alpha.shape
    out = np.zeros((h, w, 4), dtype=np.uint8)
    out[..., 0], out[..., 1], out[..., 2] = NAVY
    out[..., 3] = (alpha * 255).round().astype(np.uint8)
    img = Image.fromarray(out, 'RGBA')
    bbox = Image.fromarray((alpha > 0.08).astype(np.uint8) * 255).getbbox()
    img = img.crop(bbox)
    target_h = 240
    img = img.resize((max(1, round(img.width * target_h / img.height)), target_h), Image.LANCZOS)
    img.save(f'{OUT}/{name}.png', optimize=True)
    img.save(f'{OUT}/{name}.webp', quality=90, method=6)
    print(name, img.size)
