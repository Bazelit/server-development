import subprocess
import pytest

# Для Windows
INTERPRETER = 'python'
# Для MAC
# INTERPRETER = 'python3' 

def run_script(filename, input_data=None):
    proc = subprocess.run(
        [INTERPRETER, filename],
        input='\n'.join(input_data if input_data else []),
        capture_output=True,
        text=True,
        check=False
    )
    return proc.stdout.strip()

test_data = {
    'python_if_else': [
        ('1', 'Weird'),
        ('4', 'Not Weird'),
        ('3', 'Weird'),
        ('6','Weird'),
        ('22', 'Not Weird'),
        ('2', 'Not Weird'),
        ('5', 'Weird'),
        ('20', 'Weird'),
        ('21', 'Weird'),
        ('100', 'Not Weird'),
        ('99', 'Weird'),
        ('18', 'Weird')
    ],
    'arithmetic_operators': [
        (['1', '2'], ['3', '-1', '2']),
        (['10', '5'], ['15', '5', '50']),
        (['3', '5'], ['8', '-2', '15']),
        (['5', '5'], ['10', '0', '25']),
        (['10000000000', '10000000000'], ['20000000000', '0', '100000000000000000000']),
        (['1', '10000000000'], ['10000000001', '-9999999999', '10000000000'])
    ],
    'division': [
        (['3', '5'], ['0', '0.6']),
        (['10', '2'], ['5', '5.0']),
        (['7', '2'], ['3', '3.5']),
        (['1', '3'], ['0', str(1 / 3)]),
        (['100', '1'], ['100', '100.0']),
        (['0', '5'], ['0', '0.0']),
        (['5', '0'], ['Деление на ноль'])
    ],
    'loops': [
        ('1', ['0']),
        ('3', ['0', '1', '4']),
        ('5', ['0', '1', '4', '9', '16']),
        ('20', [str(i * i) for i in range(20)])
    ],
    'print_function': [
        ('1', '1'),
        ('3', '123'),
        ('5', '12345'),
        ('10', '12345678910'),
        ('20', ''.join(str(i) for i in range(1, 21)))
    ],
    'second_score': [
        (['5', '2 3 6 6 5'], '5'),
        (['2', '1 2'], '1'),
        (['4', '7 7 7 3'], '3'),
        (['5', '10 9 8 7 6'], '9'),
        (['3', '-1 -2 -3'], '-2'),
        (['6', '0 4 4 4 1 1'], '1')
    ],
    'nested_list': [
        (['5', 'Гарри', '37.21', 'Берри', '37.21', 'Тина', '37.2', 'Акрити', '41', 'Харш', '39'],
         ['Берри', 'Гарри']),
        (['3', 'chi', '20.0', 'beta', '50.0', 'alpha', '50.0'], ['alpha', 'beta']),
        (['2', 'a', '1', 'b', '2'], ['b']),
        (['4', 'd', '5', 'c', '4', 'b', '3', 'a', '3'], ['c']),
        (['5', 'x', '1', 'y', '1', 'z', '2', 'w', '2', 'v', '3'], ['w', 'z']),
        (['3', 'Bob', '10', 'Al', '20', 'Cy', '30'], ['Al'])
    ],
    'lists': [
        (['12', 'insert 0 5', 'insert 1 10', 'insert 0 6', 'print', 'remove 6', 'append 9',
          'append 1', 'sort', 'print', 'pop', 'reverse', 'print'],
         ['[6, 5, 10]', '[1, 5, 9, 10]', '[9, 5, 1]']),
        (['4', 'append 1', 'append 2', 'insert 1 3', 'print'], ['[1, 3, 2]']),
        (['1', 'print'], ['[]']),
        (['5', 'append 3', 'append 3', 'append 4', 'remove 3', 'print'], ['[3, 4]']),
        (['4', 'append -1', 'append -5', 'sort', 'print'], ['[-5, -1]']),
        (['5', 'append 1', 'append 2', 'pop', 'pop', 'print'], ['[]'])
    ],
    'swap_case': [
        ('Www.MosPolytech.ru', 'wWW.mOSpOLYTECH.RU'),
        ('Pythonist 2', 'pYTHONIST 2'),
        ('abc', 'ABC'),
        ('ABC', 'abc'),
        ('12345!?', '12345!?'),
        ('Привет Мир', 'пРИВЕТ мИР')
    ],
    'split_and_join': [
        ('this is a string', 'this-is-a-string'),
        ('word', 'word'),
        ('a  b', 'a-b'),
        ('this is a string   ', 'this-is-a-string'),
        ('1 2 3', '1-2-3')
    ],
    'anagram': [
        (['listen', 'silent'], 'YES'),
        (['abc', 'abd'], 'NO'),
        (['abc', 'ab'], 'NO'),
        (['aab', 'abb'], 'NO'),
        (['a', 'a'], 'YES'),
        (['Abc', 'abc'], 'NO'),
        (['aabbcc', 'ccbbaa'], 'YES')
    ],
    'metro': [
        (['3', '1 5', '2 6', '7 9', '5'], '2'),
        (['3', '1 5', '2 6', '7 9', '1'], '1'),
        (['3', '1 5', '2 6', '7 9', '0'], '0'),
        (['3', '1 5', '2 6', '7 9', '7'], '1'),
        (['3', '1 5', '2 6', '7 9', '6'], '1'),
        (['3', '1 5', '2 6', '7 9', '10'], '0'),
        (['1', '0 100', '50'], '1')
    ],
    'minion_game': [
        ('BANANA', 'Стюарт 12'),
        ('A', 'Кевин 1'),
        ('B', 'Стюарт 1'),
        ('AB', 'Кевин 2'),
        ('BA', 'Стюарт 2'),
        ('ABB', 'Ничья 3')
    ],
    'is_leap': [
        ('1900', 'False'),
        ('2000', 'True'),
        ('2024', 'True'),
        ('2023', 'False'),
        ('2100', 'False'),
        ('2400', 'True'),
        ('2016', 'True'),
        ('2200', 'False')
    ],
    'happiness': [
        (['3 2', '1 5 3', '3 1', '5 7'], '1'),
        (['3 1', '1 1 1', '1', '2'], '3'),
        (['2 1', '2 2', '1', '2'], '-2'),
        (['1 1', '5', '1', '2'], '0'),
        (['4 2', '1 2 3 4', '1 2', '3 4'], '0')
    ],
    'pirate_ship': [
        (['50 3', 'a 10 60', 'b 20 100', 'c 30 120'], ['b 20 100', 'c 20 80', 'a 10 60']),
        (['5 1', 'x 2 3'], ['x 2 3']),
        (['4 2', 'a 3 5', 'b 3 4'], ['a 3 5', 'b 1 1.33']),
        (['0 1', 'x 2 3'], ['']),
        (['10 2', 'g 4 100', 's 4 20'], ['g 4 100', 's 4 20'])
    ],
    'matrix_mult': [
        (['2', '1 2', '3 4', '5 6', '7 8'], ['19 22', '43 50']),
        (['2', '1 0', '0 1', '5 6', '7 8'], ['5 6', '7 8']),
        (['2', '0 0', '0 0', '1 2', '3 4'], ['0 0', '0 0']),
        (['3', '1 2 3', '4 5 6', '7 8 9', '1 0 0', '0 1 0', '0 0 1'],
         ['1 2 3', '4 5 6', '7 8 9']),
        (['2', '-1 2', '3 -4', '1 1', '1 1'], ['1 1', '-1 -1'])
    ]
}

def test_hello_world():
    assert run_script('hello_world.py') == 'Hello, world!'

def test_hello():
    assert run_script('hello.py') == 'Hello, World!'

@pytest.mark.parametrize("input_data, expected", test_data['python_if_else'])
def test_python_if_else(input_data, expected):
    assert run_script('python_if_else.py', [input_data]) == expected

@pytest.mark.parametrize("input_data, expected", test_data['arithmetic_operators'])
def test_arithmetic_operators(input_data, expected):
    assert run_script('arithmetic_operators.py', input_data).split('\n') == expected

@pytest.mark.parametrize("input_data, expected", test_data['division'])
def test_division(input_data, expected):
    assert run_script('division.py', input_data).split('\n') == expected

@pytest.mark.parametrize("input_data, expected", test_data['loops'])
def test_loops(input_data, expected):
    assert run_script('loops.py', [input_data]).split('\n') == expected

@pytest.mark.parametrize("input_data, expected", test_data['print_function'])
def test_print_function(input_data, expected):
    assert run_script('print_function.py', [input_data]) == expected

@pytest.mark.parametrize("input_data, expected", test_data['second_score'])
def test_second_score(input_data, expected):
    assert run_script('second_score.py', input_data) == expected

@pytest.mark.parametrize("input_data, expected", test_data['nested_list'])
def test_nested_list(input_data, expected):
    assert run_script('nested_list.py', input_data).split('\n') == expected

@pytest.mark.parametrize("input_data, expected", test_data['lists'])
def test_lists(input_data, expected):
    assert run_script('lists.py', input_data).split('\n') == expected

@pytest.mark.parametrize("input_data, expected", test_data['swap_case'])
def test_swap_case(input_data, expected):
    assert run_script('swap_case.py', [input_data]) == expected

@pytest.mark.parametrize("input_data, expected", test_data['split_and_join'])
def test_split_and_join(input_data, expected):
    assert run_script('split_and_join.py', [input_data]) == expected

def test_max_word():
    assert run_script('max_word.py') == 'сосредоточенности'

def test_price_sum():
    assert run_script('price_sum.py') == '6842.84 5891.06 6810.90'

@pytest.mark.parametrize("input_data, expected", test_data['anagram'])
def test_anagram(input_data, expected):
    assert run_script('anagram.py', input_data) == expected

@pytest.mark.parametrize("input_data, expected", test_data['metro'])
def test_metro(input_data, expected):
    assert run_script('metro.py', input_data) == expected

@pytest.mark.parametrize("input_data, expected", test_data['minion_game'])
def test_minion_game(input_data, expected):
    assert run_script('minion_game.py', [input_data]) == expected

@pytest.mark.parametrize("input_data, expected", test_data['is_leap'])
def test_is_leap(input_data, expected):
    assert run_script('is_leap.py', [input_data]) == expected

@pytest.mark.parametrize("input_data, expected", test_data['happiness'])
def test_happiness(input_data, expected):
    assert run_script('happiness.py', input_data) == expected

@pytest.mark.parametrize("input_data, expected", test_data['pirate_ship'])
def test_pirate_ship(input_data, expected):
    assert run_script('pirate_ship.py', input_data).split('\n') == expected

@pytest.mark.parametrize("input_data, expected", test_data['matrix_mult'])
def test_matrix_mult(input_data, expected):
    assert run_script('matrix_mult.py', input_data).split('\n') == expected
