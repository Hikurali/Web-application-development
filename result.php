<?php
function h($value)
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function normal_symbol_name($symbol)
{
    if ($symbol == ' ') {
        return 'пробел';
    }
    if ($symbol == "\n") {
        return 'перенос строки';
    }
    if ($symbol == "\r") {
        return 'возврат каретки';
    }
    if ($symbol == "\t") {
        return 'табуляция';
    }

    return $symbol;
}

function get_symbols($text)
{
    $symbols = array();
    $text = mb_strtolower($text, 'UTF-8');
    $length = mb_strlen($text, 'UTF-8');

    for ($i = 0; $i < $length; $i++) {
        $symbol = mb_substr($text, $i, 1, 'UTF-8');

        if (isset($symbols[$symbol])) {
            $symbols[$symbol]++;
        } else {
            $symbols[$symbol] = 1;
        }
    }

    ksort($symbols);
    return $symbols;
}

function get_words($text)
{
    $words = array();
    $text = mb_strtolower($text, 'UTF-8');

    preg_match_all('/[\p{L}]+/u', $text, $matches);

    foreach ($matches[0] as $word) {
        if (isset($words[$word])) {
            $words[$word]++;
        } else {
            $words[$word] = 1;
        }
    }

    ksort($words);
    return $words;
}

function analyze_text($text)
{
    $result = array(
        'symbols' => mb_strlen($text, 'UTF-8'),
        'letters' => 0,
        'small_letters' => 0,
        'big_letters' => 0,
        'punctuation' => 0,
        'digits' => 0,
        'words' => get_words($text),
        'symbol_list' => get_symbols($text),
    );

    $length = mb_strlen($text, 'UTF-8');

    for ($i = 0; $i < $length; $i++) {
        $symbol = mb_substr($text, $i, 1, 'UTF-8');

        if (preg_match('/^\p{L}$/u', $symbol)) {
            $result['letters']++;
        }

        if (preg_match('/^\p{Ll}$/u', $symbol)) {
            $result['small_letters']++;
        }

        if (preg_match('/^\p{Lu}$/u', $symbol)) {
            $result['big_letters']++;
        }

        if (preg_match('/^\p{P}$/u', $symbol)) {
            $result['punctuation']++;
        }

        if (preg_match('/^\p{Nd}$/u', $symbol)) {
            $result['digits']++;
        }
    }

    return $result;
}

$text = '';
if (isset($_POST['data'])) {
    $text = $_POST['data'];
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Результат анализа</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="page">
        <h1>Результат анализа</h1>

        <?php if (trim($text) == ''): ?>
            <p class="src_error">Нет текста для анализа</p>
        <?php else: ?>
            <?php $info = analyze_text($text); ?>

            <h2>Исходный текст</h2>
            <div class="src_text"><?php echo h($text); ?></div>

            <h2>Информация о тексте</h2>
            <table>
                <tr>
                    <th>Пункт</th>
                    <th>Количество</th>
                </tr>
                <tr>
                    <td>Символов, включая пробелы</td>
                    <td><?php echo $info['symbols']; ?></td>
                </tr>
                <tr>
                    <td>Букв</td>
                    <td><?php echo $info['letters']; ?></td>
                </tr>
                <tr>
                    <td>Строчных букв</td>
                    <td><?php echo $info['small_letters']; ?></td>
                </tr>
                <tr>
                    <td>Заглавных букв</td>
                    <td><?php echo $info['big_letters']; ?></td>
                </tr>
                <tr>
                    <td>Знаков препинания</td>
                    <td><?php echo $info['punctuation']; ?></td>
                </tr>
                <tr>
                    <td>Цифр</td>
                    <td><?php echo $info['digits']; ?></td>
                </tr>
                <tr>
                    <td>Слов</td>
                    <td><?php echo array_sum($info['words']); ?></td>
                </tr>
            </table>

            <h2>Вхождения символов</h2>
            <table>
                <tr>
                    <th>Символ</th>
                    <th>Количество</th>
                </tr>
                <?php foreach ($info['symbol_list'] as $symbol => $amount): ?>
                    <tr>
                        <td><?php echo h(normal_symbol_name($symbol)); ?></td>
                        <td><?php echo $amount; ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>

            <h2>Слова в тексте</h2>
            <table>
                <tr>
                    <th>Слово</th>
                    <th>Количество</th>
                </tr>
                <?php foreach ($info['words'] as $word => $amount): ?>
                    <tr>
                        <td><?php echo h($word); ?></td>
                        <td><?php echo $amount; ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>

        <a class="button-link" href="index.html">Другой анализ</a>
    </div>
</body>
</html>
