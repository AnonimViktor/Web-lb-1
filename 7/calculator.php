<?php include 'header.php'; ?>

<main class="content calculator-page">
    <h1>Калькулятор</h1>

    <div class="calc-stage">
        <div class="calc-container">
            <div class="screen" role="status" aria-label="Экран калькулятора">
                <span>0</span>
            </div>

            <div class="buttons">
                <div class="digits">
                    <button type="button" class="key digit">7</button>
                    <button type="button" class="key digit">8</button>
                    <button type="button" class="key digit">9</button>
                    <button type="button" class="key digit">4</button>
                    <button type="button" class="key digit">5</button>
                    <button type="button" class="key digit">6</button>
                    <button type="button" class="key digit">1</button>
                    <button type="button" class="key digit">2</button>
                    <button type="button" class="key digit">3</button>
                    <button type="button" class="key digit zero">0</button>
                    <button type="button" class="key digit">.</button>
                </div>

                <div class="other">
                    <button type="button" class="key operation">+</button>
                    <button type="button" class="key operation">-</button>
                    <button type="button" class="key operation">*</button>
                    <button type="button" class="key operation">/</button>
                    <button type="button" class="key bracket">(</button>
                    <button type="button" class="key bracket">)</button>
                    <button type="button" class="key result">=</button>
                    <button type="button" class="key clear" aria-label="Очистить">C</button>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>
