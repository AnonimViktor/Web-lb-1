<?php include 'header.php'; ?>

<main class="content">
    <h1>Основы JavaScript</h1>
    <p>Измените значения в любом примере и нажмите «Вычислить».</p>

    <section class="block">
        <h2>Возведение в степень</h2>
        <form class="lab-form" id="power-form">
            <label for="base">Основание</label>
            <input type="number" id="base" name="base" step="any" value="2" required>

            <label for="exponent">Степень (от 1 до 10 000)</label>
            <input type="number" id="exponent" name="exponent" min="1" max="10000" value="3" required>

            <button type="submit">Вычислить</button>
            <output class="lab-result" for="base exponent"></output>
        </form>
    </section>

    <section class="block">
        <h2>Наибольший общий делитель</h2>
        <form class="lab-form" id="gcd-form">
            <label for="first">Первое число</label>
            <input type="text" inputmode="numeric" pattern="[0-9]+" id="first" name="first" value="18" required>

            <label for="second">Второе число</label>
            <input type="text" inputmode="numeric" pattern="[0-9]+" id="second" name="second" value="12" required>

            <button type="submit">Вычислить</button>
            <output class="lab-result" for="first second"></output>
        </form>
    </section>

    <section class="block">
        <h2>Наименьшая цифра</h2>
        <form class="lab-form" id="digit-form">
            <label for="digits">Число</label>
            <input type="text" inputmode="numeric" pattern="[0-9]+" id="digits" name="digits" value="503" required>

            <button type="submit">Вычислить</button>
            <output class="lab-result" for="digits"></output>
        </form>
    </section>

    <section class="block">
        <h2>Согласование числа и слова «запись»</h2>
        <form class="lab-form" id="records-form">
            <label for="count">Количество записей</label>
            <input type="text" inputmode="numeric" pattern="[0-9]+" id="count" name="count" value="21" required>

            <button type="submit">Вычислить</button>
            <output class="lab-result" for="count"></output>
        </form>
    </section>

    <section class="block">
        <h2>Числа Фибоначчи</h2>
        <p>По примеру из методички: <code>fibb(1) = 1</code>, <code>fibb(2) = 2</code>, <code>fibb(3) = 3</code>. При номере 0 результат равен 1.</p>
        <form class="lab-form" id="fibonacci-form">
            <label for="position">Номер (от 0 до 1000)</label>
            <input type="number" id="position" name="position" min="0" max="1000" value="10" required>

            <button type="submit">Вычислить</button>
            <output class="lab-result" for="position"></output>
        </form>
    </section>
</main>

<script>
function pow(base, exponent) {
    if (!Number.isSafeInteger(exponent) || exponent < 1) {
        throw new RangeError('Степень должна быть натуральным числом в диапазоне Number.');
    }

    let result = 1;

    for (let step = 0; step < exponent; step++) {
        result *= base;
    }

    return result;
}

function gcd(first, second) {
    while (second) {
        const remainder = first % second;
        first = second;
        second = remainder;
    }

    return first;
}

function minDigit(number) {
    const digits = BigInt(number).toString();
    let minimum = 9;

    for (const digit of digits) {
        minimum = Math.min(minimum, Number(digit));
    }

    return minimum;
}

function pluralizeRecords(number) {
    const count = BigInt(number);
    const ending = count % 100n;
    const lastDigit = count % 10n;
    const hasSpecialEnding = ending >= 11n && ending <= 14n;
    const start = 'В результате выполнения запроса';

    if (!hasSpecialEnding && lastDigit === 1n) {
        return `${start} была найдена ${count} запись`;
    }
    if (!hasSpecialEnding && lastDigit >= 2n && lastDigit <= 4n) {
        return `${start} были найдены ${count} записи`;
    }

    return `${start} было найдено ${count} записей`;
}

function fibb(position) {
    let current = 1n;
    let next = 1n;

    for (let index = 0; index < position; index++) {
        const sum = current + next;
        current = next;
        next = sum;
    }

    return current;
}

function connectCalculator(formId, calculate) {
    const form = document.getElementById(formId);
    const output = form.querySelector('output');

    function showResult() {
        const result = calculate(form.elements);
        output.textContent = typeof result === 'number' && !Number.isFinite(result)
            ? 'Результат слишком велик для типа Number.'
            : String(result);
    }

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        showResult();
    });
    showResult();
}

connectCalculator('power-form', (fields) => pow(fields.base.valueAsNumber, fields.exponent.valueAsNumber));
connectCalculator('gcd-form', (fields) => gcd(BigInt(fields.first.value), BigInt(fields.second.value)));
connectCalculator('digit-form', (fields) => minDigit(fields.digits.value));
connectCalculator('records-form', (fields) => pluralizeRecords(fields.count.value));
connectCalculator('fibonacci-form', (fields) => fibb(fields.position.valueAsNumber));
</script>

<?php include 'footer.php'; ?>
