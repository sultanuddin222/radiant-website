"""Wrap every top-level function of a snippet in its own if ( ! function_exists( 'name' ) ) guard.
Code Snippets checks each function name before activating a snippet; a per-function guard keeps it from
reporting "Cannot redeclare function" when another snippet (or an older copy) already defines it."""
import re, sys


def guard(src):
    lines = src.split('\n'); out = []; i = 0; n = 0
    while i < len(lines):
        m = re.match(r'^\tfunction ([a-zA-Z0-9_]+)\s*\(', lines[i])
        if m:
            # include a doc comment directly above
            j = i
            while j < len(lines) and lines[j] != '\t}':
                j += 1
            assert j < len(lines), m.group(1)
            out.append(f"\tif ( ! function_exists( '{m.group(1)}' ) ) {{")
            out.extend(lines[i:j + 1])
            out.append('\t}')
            i = j + 1; n += 1
            continue
        out.append(lines[i]); i += 1
    return '\n'.join(out), n


if __name__ == '__main__':
    for f in sys.argv[1:]:
        s, n = guard(open(f, encoding='utf-8').read())
        open(f, 'w', encoding='utf-8').write(s)
        print(f, n, 'functions guarded')
