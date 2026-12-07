#!/usr/bin/env python3
"""Compile wp-content/themes/ncpd/languages/<locale>.tsv (source<TAB>translation) into <locale>.po and <locale>.mo."""
import struct, sys, pathlib

lang_dir = pathlib.Path(__file__).resolve().parent.parent / 'wp-content/themes/ncpd/languages'
for tsv in lang_dir.glob('*.tsv'):
    locale = tsv.stem
    pairs = {}
    for n, line in enumerate(tsv.read_text(encoding='utf-8').splitlines(), 1):
        if not line.strip():
            continue
        src, _, dst = line.partition('\t')
        if not dst:
            sys.exit(f'{tsv}:{n}: missing translation')
        pairs[src] = dst
    header = f'Content-Type: text/plain; charset=UTF-8\nLanguage: {locale}\nPlural-Forms: nplurals=2; plural=(n != 1);\n'
    esc = lambda s: s.replace('\\', '\\\\').replace('"', '\\"')
    po = [f'msgid ""\nmsgstr "{esc(header).replace(chr(10), chr(92) + "n")}"\n']
    po += [f'msgid "{esc(k)}"\nmsgstr "{esc(v)}"\n' for k, v in pairs.items()]
    (lang_dir / f'{locale}.po').write_text('\n'.join(po), encoding='utf-8')

    entries = sorted([('', header)] + list(pairs.items()), key=lambda kv: kv[0].encode())
    ids = [k.encode() for k, _ in entries]
    strs = [v.encode() for _, v in entries]
    n = len(entries)
    o_ids, o_strs = 28, 28 + n * 8
    data_start = 28 + n * 16
    id_tab, str_tab, blob = [], [], b''
    for s in ids:
        id_tab.append((len(s), data_start + len(blob))); blob += s + b'\0'
    for s in strs:
        str_tab.append((len(s), data_start + len(blob))); blob += s + b'\0'
    out = struct.pack('<7I', 0x950412de, 0, n, o_ids, o_strs, 0, 0)
    out += b''.join(struct.pack('<2I', *t) for t in id_tab)
    out += b''.join(struct.pack('<2I', *t) for t in str_tab)
    (lang_dir / f'{locale}.mo').write_bytes(out + blob)
    print(f'{locale}: {len(pairs)} strings')
