<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Лабораторная работа 7</title>
    <link rel="stylesheet" href="style.css">
    <script>
        function setHTML(element, txt) {
            if (element.innerHTML) {
                element.innerHTML = txt;
            } else {
                var range = document.createRange();
                range.selectNodeContents(element);
                range.deleteContents();
                var fragment = range.createContextualFragment(txt);
                element.appendChild(fragment);
            }
        }

        function addElement() {
            var table = document.getElementById('elements');
            var index = table.rows.length;

            var row = table.insertRow(index);
            var numberCell = row.insertCell(0);
            var inputCell = row.insertCell(1);

            numberCell.className = 'number_col';
            inputCell.className = 'element_row';

            setHTML(numberCell, index);
            setHTML(inputCell, '<input type="text" name="element' + index + '" placeholder="Введите число">');

            document.getElementById('arrLength').value = table.rows.length;
        }
    </script>
</head>
<body>
    <div class="page">
        <h1>Лабораторная работа №7</h1>
        <p class="hint">
            Введите элементы массива, выберите алгоритм сортировки и нажмите кнопку сортировки.
            Результат откроется в новой вкладке.
        </p>

        <form action="sort.php" method="post" target="_blank">
            <table id="elements">
                <tr>
                    <td class="number_col">0</td>
                    <td class="element_row">
                        <input type="text" name="element0" placeholder="Введите число">
                    </td>
                </tr>
            </table>

            <input type="hidden" name="arrLength" id="arrLength" value="1">

            <label for="algoritm">Алгоритм сортировки</label>
            <select name="algoritm" id="algoritm">
                <option value="0">Сортировка выбором</option>
                <option value="1">Пузырьковый алгоритм</option>
                <option value="2">Алгоритм Шелла</option>
                <option value="3">Алгоритм садового гнома</option>
                <option value="4">Быстрая сортировка</option>
                <option value="5">Встроенная функция PHP sort()</option>
            </select>

            <div class="buttons">
                <button type="button" onclick="addElement()">Добавить еще один элемент</button>
                <input type="submit" value="Сортировать массив">
            </div>
        </form>
    </div>
</body>
</html>
