import functools
from datetime import datetime


def function_logger(path):
    """Декоратор: дописывает в файл path информацию о каждом вызове функции."""
    def decorator(func):
        @functools.wraps(func)
        def wrapper(*args, **kwargs):
            start = datetime.now()
            result = func(*args, **kwargs)
            end = datetime.now()

            lines = [func.__name__, str(start)]
            if args:
                lines.append(str(args))
            if kwargs:
                lines.append(str(kwargs))
            lines.append('-' if result is None else str(result))
            lines.append(str(end))
            lines.append(str(end - start))

            with open(path, 'a', encoding='utf-8') as f:
                f.write('\n'.join(lines) + '\n')
            return result
        return wrapper
    return decorator
