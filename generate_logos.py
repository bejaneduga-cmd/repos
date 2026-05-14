import zlib

def png_chunk(chunk_type: bytes, data: bytes) -> bytes:
    chunk = chunk_type + data
    return len(data).to_bytes(4, 'big') + chunk + zlib.crc32(chunk).to_bytes(4, 'big')


def write_png(path, width, height, pixels):
    assert len(pixels) == width * height * 4
    data = b''.join(
        b'\x00' + pixels[y*width*4:(y+1)*width*4]
        for y in range(height)
    )
    compressed = zlib.compress(data)
    with open(path, 'wb') as f:
        f.write(b'\x89PNG\r\n\x1a\n')
        f.write(png_chunk(b'IHDR', width.to_bytes(4, 'big') + height.to_bytes(4, 'big') + b'\x08\x06\x00\x00\x00') )
        f.write(png_chunk(b'IDAT', compressed))
        f.write(png_chunk(b'IEND', b''))


def make_image(width, height, bg, shapes, text=None, text_color=(0,0,0)):
    pixels = bytearray(width * height * 4)
    for y in range(height):
        for x in range(width):
            i = (y * width + x) * 4
            pixels[i:i+4] = bytes((*bg, 255))
    for shape in shapes:
        if shape['type'] == 'rect':
            x0, y0, x1, y1, color = shape['x0'], shape['y0'], shape['x1'], shape['y1'], shape['color']
            for y in range(max(0,y0), min(height,y1)):
                for x in range(max(0,x0), min(width,x1)):
                    i = (y * width + x) * 4
                    pixels[i:i+4] = bytes((*color, 255))
    if text:
        font = {
            'A': [0b01110,0b10001,0b10001,0b11111,0b10001,0b10001,0b10001],
            'E': [0b11111,0b10000,0b10000,0b11110,0b10000,0b10000,0b11111],
            'S': [0b01111,0b10000,0b10000,0b01110,0b00001,0b00001,0b11110],
            'U': [0b10001,0b10001,0b10001,0b10001,0b10001,0b10001,0b01110],
            'W': [0b10001,0b10001,0b10001,0b10101,0b10101,0b10101,0b01010],
            'M': [0b10001,0b11011,0b10101,0b10101,0b10001,0b10001,0b10001],
            'P': [0b11110,0b10001,0b10001,0b11110,0b10000,0b10000,0b10000],
        }
        x = 20
        y = 25
        scale = 8
        for char in text:
            glyph = font.get(char.upper())
            if glyph is None:
                x += 6 * scale
                continue
            for gy, row in enumerate(glyph):
                for bit in range(5):
                    if row & (1 << (4-bit)):
                        for dy in range(scale):
                            for dx in range(scale):
                                px = x + bit*scale + dx
                                py = y + gy*scale + dy
                                if 0 <= px < width and 0 <= py < height:
                                    i = (py * width + px) * 4
                                    pixels[i:i+4] = bytes((*text_color, 255))
            x += 6 * scale
    return bytes(pixels)

wmsu_pixels = make_image(260, 100, (255,255,255), [
    {'type':'rect','x0':0,'y0':0,'x1':260,'y1':100,'color':(255,255,255)},
    {'type':'rect','x0':0,'y0':0,'x1':260,'y1':16,'color':(22,93,255)},
    {'type':'rect','x0':0,'y0':84,'x1':260,'y1':100,'color':(22,93,255)},
    {'type':'rect','x0':0,'y0':0,'x1':16,'y1':100,'color':(22,93,255)},
    {'type':'rect','x0':244,'y0':0,'x1':260,'y1':100,'color':(22,93,255)}], text="WMSU", text_color=(22,93,255))
write_png('images/wmsu logo.png', 260, 100, wmsu_pixels)

esu_pixels = make_image(260, 100, (255,255,255), [
    {'type':'rect','x0':0,'y0':0,'x1':260,'y1':18,'color':(220,20,60)},
    {'type':'rect','x0':0,'y0':82,'x1':260,'y1':100,'color':(220,20,60)},
    {'type':'rect','x0':0,'y0':0,'x1':18,'y1':100,'color':(220,20,60)},
    {'type':'rect','x0':242,'y0':0,'x1':260,'y1':100,'color':(220,20,60)}], text="ESU", text_color=(220,20,60))
write_png('images/esu logo.png', 260, 100, esu_pixels)
print('Created PNG logo files.')
