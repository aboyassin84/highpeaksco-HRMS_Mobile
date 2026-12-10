#!/usr/bin/env python3
"""Generate High Peaks PWA PNG icons without extra dependencies."""
import os
import struct
import zlib


def pixel(x, y, size, maskable=False):
    nx = x / (size - 1)
    ny = y / (size - 1)
    r = int(26 + (99 - 26) * nx)
    g = int(26 + (102 - 26) * (1 - ny))
    b = int(46 + (241 - 46) * nx)
    margin = int(size * 0.12) if maskable else int(size * 0.08)
    cx, cy = size / 2, size / 2 + size * 0.06
    peak = (cx, margin + size * 0.16)
    left = (margin + size * 0.08, size - margin)
    right = (size - margin - size * 0.08, size - margin)
    ridge = (cx - size * 0.12, cy)
    snow_left = (cx - size * 0.05, margin + size * 0.28)
    snow_right = (cx + size * 0.08, margin + size * 0.32)

    def in_tri(p1, p2, p3):
        def sign(a, b, c):
            return (a[0] - c[0]) * (b[1] - c[1]) - (b[0] - c[0]) * (a[1] - c[1])
        d1 = sign((x, y), p1, p2)
        d2 = sign((x, y), p2, p3)
        d3 = sign((x, y), p3, p1)
        has_neg = (d1 < 0) or (d2 < 0) or (d3 < 0)
        has_pos = (d1 > 0) or (d2 > 0) or (d3 > 0)
        return not (has_neg and has_pos)

    if in_tri(peak, left, right):
        if in_tri(peak, snow_left, snow_right):
            return 255, 255, 255, 255
        shade = 220 - int(40 * ny)
        return shade, shade, min(255, shade + 20), 255
    if in_tri(ridge, left, (cx, size - margin)):
        return max(r - 20, 0), max(g - 20, 0), min(b + 10, 255), 255
    return r, g, b, 255


def write_png(path, size, maskable=False):
    raw = bytearray()
    for y in range(size):
        raw.append(0)
        for x in range(size):
            raw.extend(pixel(x, y, size, maskable))
    compressed = zlib.compress(bytes(raw), 9)

    def chunk(tag, data):
        return struct.pack('>I', len(data)) + tag + data + struct.pack('>I', zlib.crc32(tag + data) & 0xFFFFFFFF)

    png = b'\x89PNG\r\n\x1a\n'
    png += chunk(b'IHDR', struct.pack('>IIBBBBB', size, size, 8, 6, 0, 0, 0))
    png += chunk(b'IDAT', compressed)
    png += chunk(b'IEND', b'')
    os.makedirs(os.path.dirname(path), exist_ok=True)
    with open(path, 'wb') as handle:
        handle.write(png)


def main():
    root = os.path.join(os.path.dirname(__file__), '..', 'public', 'pwa')
    write_png(os.path.join(root, 'icon-192.png'), 192, False)
    write_png(os.path.join(root, 'icon-512.png'), 512, False)
    write_png(os.path.join(root, 'icon-192-maskable.png'), 192, True)
    write_png(os.path.join(root, 'icon-512-maskable.png'), 512, True)
    print('PWA icons generated in', os.path.abspath(root))


if __name__ == '__main__':
    main()
