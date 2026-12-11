const priorities = {
    '+': 1,
    '-': 1,
    '*': 2,
    '/': 2,
    'u+': 3,
    'u-': 3,
};

function isNumeric(value) {
    return /^[+-]?(?:\d+(?:\.\d*)?|\.\d+)$/.test(value);
}

function isOperation(value) {
    return /^[+*/-]$/.test(value);
}

function tokenize(expression) {
    return expression.match(/[\d.]+|[()+*/-]/g) ?? [];
}

function compile(expression) {
    const output = [];
    const operators = [];
    let expectOperand = true;

    for (const token of tokenize(expression)) {
        if (isNumeric(token)) {
            output.push(token);
        } else if (token === '(') {
            operators.push(token);
        } else if (token === ')') {
            while (operators.length > 0 && operators.at(-1) !== '(') {
                output.push(operators.pop());
            }
            operators.pop();
        } else if (isOperation(token)) {
            if (expectOperand && (token === '+' || token === '-')) {
                operators.push('u' + token);
                continue;
            }
            while (operators.length > 0 && operators.at(-1) !== '(' &&
                priorities[operators.at(-1)] >= priorities[token]) {
                output.push(operators.pop());
            }
            operators.push(token);
        }
        expectOperand = isOperation(token) || token === '(';
    }
    while (operators.length > 0) {
        output.push(operators.pop());
    }
    return output.join(' ');
}

function evaluate(postfix) {
    const numbers = [];

    for (const token of postfix.trim().split(/\s+/)) {
        if (isNumeric(token)) {
            numbers.push(Number(token));
            continue;
        }
        if (token === 'u+') {
            continue;
        }
        if (token === 'u-') {
            const operand = numbers.pop();
            numbers.push(-operand);
            continue;
        }

        const right = numbers.pop();
        const left = numbers.pop();

        if (token === '+') {
            numbers.push(left + right);
        } else if (token === '-') {
            numbers.push(left - right);
        } else if (token === '*') {
            numbers.push(left * right);
        } else if (token === '/') {
            numbers.push(left / right);
        }
    }

    return numbers.pop();
}

const screenValue = document.querySelector('.screen span');
const resultFormat = new Intl.NumberFormat('en-US', {
    useGrouping: false,
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
});
let showingResult = false;

function clickHandler(event) {
    const key = event.target.closest('button.key');
    if (!key) {
        return;
    }

    let expression = screenValue.textContent;
    const symbol = key.textContent.trim();
    if (key.classList.contains('clear')) {
        screenValue.textContent = '0';
        showingResult = false;
        return;
    }

    if (key.classList.contains('result')) {
        if (expression && !showingResult) {
            const postfix = compile(expression);
            const result = evaluate(postfix);
            screenValue.textContent = Number.isFinite(result) ? resultFormat.format(result) : 'Не определено';
            showingResult = true;
        }
        return;
    }

    const isOperatorKey = isOperation(symbol);
    if (showingResult && (!isOperatorKey || !isNumeric(expression))) {
        expression = '0';
    }
    if (expression === '0' && !isOperatorKey && symbol !== '.') {
        expression = '';
    }
    const hasPendingOperator = isOperation(expression.at(-1)) &&
        '0123456789.)'.includes(expression.at(-2));
    if (isOperatorKey && hasPendingOperator) {
        expression = expression.slice(0, -1);
    }

    screenValue.textContent = expression + symbol;
    showingResult = false;
}

document.querySelector('.buttons').addEventListener('click', clickHandler);
