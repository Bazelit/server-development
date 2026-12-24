import math
import os
import random
import re
import shutil
import subprocess
import sys

import pytest

from fact import fact_rec, fact_it
from show_employee import show_employee
from sum_and_sub import sum_and_sub
from process_list import process_list, process_list_gen, process_list_loop
from my_sum import my_sum
from files_sort import sort_files
from file_search import find_file, first_lines
from email_validation import fun, filter_mail
from fibonacci import cube, fibonacci
from average_scores import compute_average_scores
from plane_angle import Point, plane_angle
from phone_number import sort_phone
from people_sort import name_format
from complex_numbers import Complex
from circle_square_mk import circle_square_mk
from log_decorator import function_logger

HERE = os.path.dirname(os.path.abspath(__file__))
# интерпретатор, под которым запущены тесты (работает и на Windows, и на Linux/Mac)
INTERPRETER = sys.executable


def run_script(filename, input_data=None, args=None, cwd=None):
    proc = subprocess.run(
        [INTERPRETER, os.path.join(HERE, filename)] + (args or []),
        input='\n'.join(input_data if input_data else []),
        capture_output=True,
        text=True,
        check=False,
        cwd=cwd
    )
    return proc.stdout.strip()


# ---------- 1. Факториал ----------
FACT = [(0, 1), (1, 1), (2, 2), (3, 6), (5, 120), (10, 3628800),
        (20, 2432902008176640000)]


@pytest.mark.parametrize("n, expected", FACT)
def test_fact_it(n, expected):
    assert fact_it(n) == expected


@pytest.mark.parametrize("n, expected", FACT)
def test_fact_rec(n, expected):
    assert fact_rec(n) == expected


@pytest.mark.parametrize("n", [1000, 100000])
def test_fact_big(n):
    expected = math.factorial(n)
    assert fact_rec(n) == expected
    assert fact_it(n) == expected


# ---------- 2. show_employee ----------
def test_show_employee_with_salary():
    assert show_employee("Иванов Иван Иванович", 30000) == "Иванов Иван Иванович: 30000 ₽"


def test_show_employee_default_salary():
    assert show_employee("Петров Пётр Петрович") == "Петров Пётр Петрович: 100000 ₽"


def test_show_employee_keyword_salary():
    assert show_employee("Сидоров Сидор", salary=45000) == "Сидоров Сидор: 45000 ₽"


def test_show_employee_zero_salary():
    assert show_employee("Сидоров Сидор", 0) == "Сидоров Сидор: 0 ₽"


# ---------- 3. sum_and_sub ----------
@pytest.mark.parametrize("a, b, expected", [
    (3, 2, (5, 1)),
    (2, 3, (5, -1)),
    (0, 0, (0, 0)),
    (-1, -4, (-5, 3)),
    (1.5, 0.5, (2.0, 1.0)),
    (0.1, 0.2, (0.3, -0.1)),
])
def test_sum_and_sub(a, b, expected):
    assert sum_and_sub(a, b) == pytest.approx(expected)


# ---------- 4. process_list ----------
PROCESS = [
    ([1, 2, 3, 4], [1, 4, 27, 16]),
    ([0], [0]),
    ([-2, -3], [4, -27]),
    ([10], [100]),
    ([5, 5, 5], [125, 125, 125]),
]


@pytest.mark.parametrize("arr, expected", PROCESS)
def test_process_list(arr, expected):
    assert process_list(arr) == expected


@pytest.mark.parametrize("arr, expected", PROCESS)
def test_process_list_gen(arr, expected):
    assert list(process_list_gen(arr)) == expected


def test_process_list_equivalence():
    data = list(range(-50, 50))
    assert process_list(data) == process_list_loop(data) == list(process_list_gen(data))


def test_process_list_gen_is_lazy():
    gen = process_list_gen([1, 2])
    assert iter(gen) is gen
    assert next(gen) == 1


# ---------- 5. my_sum ----------
@pytest.mark.parametrize("args, expected", [
    ((), 0),
    ((7,), 7),
    ((1, 2, 3), 6),
    ((-1, 1), 0),
    ((1.5, 2.5), 4.0),
    ((0.1, 0.2, 0.3), 0.6),
])
def test_my_sum(args, expected):
    assert my_sum(*args) == pytest.approx(expected)


# ---------- 6. my_sum_argv ----------
@pytest.mark.parametrize("args, expected", [
    (['1', '2', '3', '4', '5'], '15'),
    (['7'], '7'),
    ([], '0'),
    (['-3', '3'], '0'),
    (['1.5', '2.5'], '4.0'),
])
def test_my_sum_argv(args, expected):
    assert run_script('my_sum_argv.py', args=args) == expected


# ---------- 7. files_sort ----------
def make_files(directory, names):
    for name in names:
        (directory / name).write_text('x')


def test_sort_files_by_extension(tmp_path):
    make_files(tmp_path, ['c.txt', 'b.py', 'a.txt', 'c.py', 'a.py', 'b.txt'])
    assert sort_files(str(tmp_path)) == ['a.py', 'b.py', 'c.py', 'a.txt', 'b.txt', 'c.txt']


def test_sort_files_skips_directories(tmp_path):
    make_files(tmp_path, ['a.py'])
    (tmp_path / 'subdir').mkdir()
    (tmp_path / 'subdir' / 'inner.py').write_text('x')
    assert sort_files(str(tmp_path)) == ['a.py']


def test_sort_files_empty(tmp_path):
    assert sort_files(str(tmp_path)) == []


def test_sort_files_no_extension(tmp_path):
    make_files(tmp_path, ['b.py', 'README', 'a.py'])
    assert sort_files(str(tmp_path)) == ['README', 'a.py', 'b.py']


def test_sort_files_single_extension(tmp_path):
    make_files(tmp_path, ['z.md', 'a.md', 'm.md'])
    assert sort_files(str(tmp_path)) == ['a.md', 'm.md', 'z.md']


def test_files_sort_cli(tmp_path):
    make_files(tmp_path, ['b.txt', 'a.py', 'a.txt'])
    (tmp_path / 'dir').mkdir()
    out = run_script('files_sort.py', args=[str(tmp_path)])
    assert out.split('\n') == ['a.py', 'a.txt', 'b.txt']


# ---------- 8. file_search ----------
def test_find_file_in_root(tmp_path):
    (tmp_path / 'a.txt').write_text('x')
    assert find_file('a.txt', str(tmp_path)) == str(tmp_path / 'a.txt')


def test_find_file_nested(tmp_path):
    deep = tmp_path / 'one' / 'two' / 'three'
    deep.mkdir(parents=True)
    (deep / 'target.txt').write_text('x')
    assert find_file('target.txt', str(tmp_path)) == str(deep / 'target.txt')


def test_find_file_missing(tmp_path):
    (tmp_path / 'a.txt').write_text('x')
    assert find_file('b.txt', str(tmp_path)) is None


def test_find_file_ignores_directory_with_same_name(tmp_path):
    (tmp_path / 'name.txt').mkdir()
    assert find_file('name.txt', str(tmp_path)) is None


def test_first_lines_limit(tmp_path):
    f = tmp_path / 'f.txt'
    f.write_text('\n'.join(str(i) for i in range(1, 11)), encoding='utf-8')
    assert first_lines(str(f)) == ['1', '2', '3', '4', '5']


def test_first_lines_short_file(tmp_path):
    f = tmp_path / 'f.txt'
    f.write_text('a\nb\n', encoding='utf-8')
    assert first_lines(str(f)) == ['a', 'b']


def test_file_search_cli_found(tmp_path):
    shutil.copy(os.path.join(HERE, 'file_search.py'), tmp_path)
    nested = tmp_path / 'x' / 'y'
    nested.mkdir(parents=True)
    (nested / 'data.txt').write_text('\n'.join(f'line{i}' for i in range(1, 9)),
                                     encoding='utf-8')
    proc = subprocess.run([INTERPRETER, str(tmp_path / 'file_search.py'), 'data.txt'],
                          capture_output=True, text=True, cwd=str(tmp_path))
    assert proc.stdout.strip().split('\n') == [f'line{i}' for i in range(1, 6)]


def test_file_search_cli_not_found(tmp_path):
    shutil.copy(os.path.join(HERE, 'file_search.py'), tmp_path)
    proc = subprocess.run([INTERPRETER, str(tmp_path / 'file_search.py'), 'nope.txt'],
                          capture_output=True, text=True, cwd=str(tmp_path))
    assert proc.stdout.strip() == 'Файл nope.txt не найден'


# ---------- 9. email_validation ----------
@pytest.mark.parametrize("email", [
    'lara@mospolytech.ru',
    'brian-23@mospolytech.ru',
    'britts_54@mospolytech.ru',
    'a@b.c',
    'A_1-b@Site9.COM',
    '123@456.abc',
])
def test_email_valid(email):
    assert fun(email) is True


@pytest.mark.parametrize("email", [
    'lara.mospolytech.ru',        # нет @
    'lara@mospolytech',           # нет расширения
    'a@b.abcd',                   # расширение длиннее 3
    'a@b.c1',                     # цифра в расширении
    'a@b-c.com',                  # дефис в названии сайта
    'a@b_c.com',                  # подчёркивание в названии сайта
    'a b@c.com',                  # пробел
    'a.b@c.com',                  # точка в имени пользователя
    '@c.com',                     # пустое имя
    'a@@c.com',                   # два @
    'a@c.co.uk',                  # две точки
    'яя@c.com',                   # не латиница
    'a@c.',                       # пустое расширение
])
def test_email_invalid(email):
    assert fun(email) is False


def test_filter_mail():
    emails = ['lara@mospolytech.ru', 'bad.ru', 'brian-23@mospolytech.ru', 'x@y.zzzz']
    assert filter_mail(emails) == ['lara@mospolytech.ru', 'brian-23@mospolytech.ru']


def test_email_cli_sorted():
    out = run_script('email_validation.py',
                     ['3', 'lara@mospolytech.ru', 'brian-23@mospolytech.ru',
                      'britts_54@mospolytech.ru'])
    assert out == "['brian-23@mospolytech.ru', 'britts_54@mospolytech.ru', 'lara@mospolytech.ru']"


# ---------- 10. fibonacci ----------
@pytest.mark.parametrize("n, expected", [
    (1, [0]),
    (2, [0, 1]),
    (5, [0, 1, 1, 2, 3]),
    (10, [0, 1, 1, 2, 3, 5, 8, 13, 21, 34]),
])
def test_fibonacci(n, expected):
    assert fibonacci(n) == expected


def test_fibonacci_15():
    result = fibonacci(15)
    assert len(result) == 15 and result[-1] == 377


@pytest.mark.parametrize("x, expected", [(0, 0), (3, 27), (-2, -8), (1.5, 3.375)])
def test_cube(x, expected):
    assert cube(x) == expected


def test_fibonacci_cubes():
    assert list(map(cube, fibonacci(5))) == [0, 1, 1, 8, 27]


def test_fibonacci_cli():
    assert run_script('fibonacci.py', ['5']) == '[0, 1, 1, 8, 27]'


# ---------- 11. average_scores ----------
def test_average_scores_example():
    scores = [(89, 90, 78, 93, 80), (90, 91, 85, 88, 86), (91, 92, 83, 89, 90.5)]
    assert compute_average_scores(scores) == pytest.approx((90.0, 91.0, 82.0, 90.0, 85.5))


def test_average_scores_single_subject():
    assert compute_average_scores([(10, 20, 30)]) == pytest.approx((10, 20, 30))


def test_average_scores_single_student():
    assert compute_average_scores([(100,), (50,), (0,)]) == pytest.approx((50.0,))


def test_average_scores_zero_and_max():
    assert compute_average_scores([(0, 100), (0, 100)]) == pytest.approx((0.0, 100.0))


def test_average_scores_returns_tuple():
    assert isinstance(compute_average_scores([(1, 2), (3, 4)]), tuple)


def test_average_scores_cli():
    out = run_script('average_scores.py',
                     ['5 3', '89 90 78 93 80', '90 91 85 88 86', '91 92 83 89 90.5'])
    assert out.split('\n') == ['90.0', '91.0', '82.0', '90.0', '85.5']


# ---------- 12. plane_angle ----------
def test_point_sub():
    p = Point(3, 5, 7) - Point(1, 2, 3)
    assert (p.x, p.y, p.z) == (2, 3, 4)


def test_point_dot():
    assert Point(1, 2, 3).dot(Point(4, 5, 6)) == 32


def test_point_cross():
    p = Point(1, 0, 0).cross(Point(0, 1, 0))
    assert (p.x, p.y, p.z) == (0, 0, 1)


def test_point_cross_anticommutative():
    a, b = Point(1, 2, 3), Point(-2, 0, 5)
    ab, ba = a.cross(b), b.cross(a)
    assert (ab.x, ab.y, ab.z) == (-ba.x, -ba.y, -ba.z)


def test_point_absolute():
    assert Point(3, 4, 0).absolute() == 5


def test_plane_angle_example():
    a, b, c, d = Point(0, 4, 5), Point(1, 7, 6), Point(0, 5, 9), Point(1, 7, 2)
    assert plane_angle(a, b, c, d) == pytest.approx(8.19, abs=0.01)


def test_plane_angle_perpendicular():
    a, b, c, d = Point(1, 0, 0), Point(0, 0, 0), Point(0, 1, 0), Point(0, 1, 1)
    assert plane_angle(a, b, c, d) == pytest.approx(90.0)


def test_plane_angle_same_plane():
    a, b, c, d = Point(0, 0, 0), Point(1, 0, 0), Point(1, 1, 0), Point(0, 1, 0)
    assert plane_angle(a, b, c, d) == pytest.approx(0.0, abs=1e-6)


def test_plane_angle_cli():
    out = run_script('plane_angle.py', ['0 4 5', '1 7 6', '0 5 9', '1 7 2'])
    assert out == '8.19'


# ---------- 13. phone_number ----------
@pytest.mark.parametrize("raw, expected", [
    ('07895462130', '+7 (789) 546-21-30'),
    ('89875641230', '+7 (987) 564-12-30'),
    ('+79875641230', '+7 (987) 564-12-30'),
    ('9195969878', '+7 (919) 596-98-78'),
])
def test_phone_format(raw, expected):
    assert sort_phone([raw]) == [expected]


def test_phone_example():
    assert sort_phone(['07895462130', '89875641230', '9195969878']) == [
        '+7 (789) 546-21-30', '+7 (919) 596-98-78', '+7 (987) 564-12-30']


def test_phone_sort_mixed_prefixes():
    assert sort_phone(['89990000001', '+79990000000']) == [
        '+7 (999) 000-00-00', '+7 (999) 000-00-01']


def test_phone_duplicates_and_empty():
    assert sort_phone(['9000000000', '89000000000']) == ['+7 (900) 000-00-00'] * 2
    assert sort_phone([]) == []


def test_phone_cli():
    out = run_script('phone_number.py', ['2', '89875641230', '9195969878'])
    assert out.split('\n') == ['+7 (919) 596-98-78', '+7 (987) 564-12-30']


# ---------- 14. people_sort ----------
def test_people_sort_example():
    people = [['Mike', 'Thomson', '20', 'M'], ['Robert', 'Bustle', '32', 'M'],
              ['Andria', 'Bustle', '30', 'F']]
    assert name_format(people) == ['Mr. Mike Thomson', 'Ms. Andria Bustle', 'Mr. Robert Bustle']


def test_people_sort_single():
    assert name_format([['Mary', 'George', '40', 'F']]) == ['Ms. Mary George']


def test_people_sort_same_age_keeps_input_order():
    people = [['B', 'B', '20', 'M'], ['A', 'A', '20', 'F'], ['C', 'C', '20', 'M']]
    assert name_format(people) == ['Mr. B B', 'Ms. A A', 'Mr. C C']


def test_people_sort_numeric_not_lexicographic():
    people = [['Old', 'Man', '10', 'M'], ['Young', 'Man', '9', 'M']]
    assert name_format(people) == ['Mr. Young Man', 'Mr. Old Man']


def test_people_sort_does_not_mutate_input():
    people = [['B', 'B', '30', 'M'], ['A', 'A', '20', 'F']]
    name_format(people)
    assert people[0][0] == 'B'


def test_people_sort_cli():
    out = run_script('people_sort.py', ['3', 'Mike Thomson 20 M', 'Robert Bustle 32 M',
                                        'Andria Bustle 30 F'])
    assert out.split('\n') == ['Mr. Mike Thomson', 'Ms. Andria Bustle', 'Mr. Robert Bustle']


# ---------- 15. complex_numbers ----------
C = Complex(2, 1)
D = Complex(5, 6)


def test_complex_add():
    assert str(C + D) == '7.00+7.00i'


def test_complex_sub():
    assert str(C - D) == '-3.00-5.00i'


def test_complex_mul():
    assert str(C * D) == '4.00+17.00i'


def test_complex_div():
    assert str(C / D) == '0.26-0.11i'


def test_complex_mod():
    assert str(C.mod()) == '2.24+0.00i'
    assert str(D.mod()) == '7.81+0.00i'


def test_complex_mod_pythagorean():
    assert str(Complex(3, 4).mod()) == '5.00+0.00i'


def test_complex_i_squared():
    assert str(Complex(0, 1) * Complex(0, 1)) == '-1.00+0.00i'


def test_complex_str_real_only():
    assert str(Complex(3, 0)) == '3.00+0.00i'


def test_complex_str_imaginary_only():
    assert str(Complex(0, 2)) == '0.00+2.00i'
    assert str(Complex(0, -2)) == '0.00-2.00i'


def test_complex_str_zero():
    assert str(Complex(0, 0)) == '0.00+0.00i'


def test_complex_div_by_zero():
    with pytest.raises(ZeroDivisionError):
        Complex(1, 1) / Complex(0, 0)


def test_complex_cli():
    out = run_script('complex_numbers.py', ['2 1', '5 6'])
    assert out.split('\n') == ['7.00+7.00i', '-3.00-5.00i', '4.00+17.00i',
                               '0.26-0.11i', '2.24+0.00i', '7.81+0.00i']


# ---------- 16. circle_square_mk ----------
@pytest.mark.parametrize("r", [1, 2, 0.5, 10])
def test_circle_mk_accuracy(r):
    random.seed(12345)
    assert circle_square_mk(r, 200000) == pytest.approx(math.pi * r * r, rel=0.02)


def test_circle_mk_zero_radius():
    assert circle_square_mk(0, 100) == 0


def test_circle_mk_bounds():
    random.seed(1)
    area = circle_square_mk(3, 1000)
    assert 0 <= area <= 4 * 3 * 3


def test_circle_mk_invalid_n():
    with pytest.raises(ValueError):
        circle_square_mk(1, 0)


def test_circle_mk_reproducible_with_seed():
    random.seed(7)
    first = circle_square_mk(1, 1000)
    random.seed(7)
    assert circle_square_mk(1, 1000) == first


def test_circle_mk_error_decreases_with_n():
    def mean_error(n):
        errs = []
        for seed in range(20):
            random.seed(seed)
            errs.append(abs(circle_square_mk(1, n) - math.pi))
        return sum(errs) / len(errs)

    assert mean_error(100000) < mean_error(100)


# ---------- 17. log_decorator ----------
DATE_RE = re.compile(r'\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}(\.\d+)?')


def read_log(path):
    return path.read_text(encoding='utf-8').split('\n')[:-1]


def test_logger_positional_args(tmp_path):
    log = tmp_path / 'test.log'

    @function_logger(str(log))
    def greeting_format(name):
        return f'Hello, {name}!'

    assert greeting_format('John') == 'Hello, John!'
    lines = read_log(log)
    assert len(lines) == 6
    assert lines[0] == 'greeting_format'
    assert DATE_RE.fullmatch(lines[1])
    assert lines[2] == "('John',)"
    assert lines[3] == 'Hello, John!'
    assert DATE_RE.fullmatch(lines[4])
    assert lines[5].startswith('0:00:00')


def test_logger_no_args_no_result(tmp_path):
    log = tmp_path / 'test.log'

    @function_logger(str(log))
    def nothing():
        pass

    nothing()
    lines = read_log(log)
    assert [lines[0], lines[2]] == ['nothing', '-']
    assert len(lines) == 5


def test_logger_kwargs(tmp_path):
    log = tmp_path / 'test.log'

    @function_logger(str(log))
    def f(a, b=0):
        return a + b

    f(1, b=2)
    lines = read_log(log)
    assert lines[2] == '(1,)' and lines[3] == "{'b': 2}" and lines[4] == '3'


def test_logger_appends(tmp_path):
    log = tmp_path / 'test.log'
    log.write_text('old line\n', encoding='utf-8')

    @function_logger(str(log))
    def f(x):
        return x

    f(1)
    f(2)
    lines = read_log(log)
    assert lines[0] == 'old line'
    assert len(lines) == 1 + 6 * 2


def test_logger_creates_file(tmp_path):
    log = tmp_path / 'new.log'
    assert not log.exists()

    @function_logger(str(log))
    def f():
        return 1

    f()
    assert log.exists()


def test_logger_keeps_function_metadata(tmp_path):
    @function_logger(str(tmp_path / 'x.log'))
    def my_func():
        """doc"""
        return 5

    assert my_func.__name__ == 'my_func'
    assert my_func.__doc__ == 'doc'
    assert my_func() == 5
