<div class="page-heading">

    <div>
        <span class="eyebrow">МЫ НА СВЯЗИ</span>

        <h1>Обратная связь</h1>

        <p class="muted">
            Есть вопрос или предложение? Напишите нам.
        </p>
    </div>

</div>

<div class="form-card narrow">

    <form
        method="post"
        action="<?= e(url('feedback')) ?>"
        class="form-stack"
    >

        <?= csrf_field() ?>

        <label>
            Ваше имя

            <input
                type="text"
                name="name"
                required
                maxlength="100"
            >
        </label>

        <label>
            Электронная почта

            <input
                type="email"
                name="email"
                required
                maxlength="190"
            >
        </label>

        <label>
            Сообщение

            <textarea
                name="message"
                rows="6"
                minlength="10"
                maxlength="3000"
                required
                placeholder="Опишите ваш вопрос…"
            ></textarea>
        </label>

        <div class="captcha-box">

            <div>
                <strong>Проверка от ботов</strong>

                <small>
                    Сколько будет
                    <?= e($_SESSION['captcha_question'] ?? '3 + 4') ?>?
                </small>
            </div>

            <input
                type="number"
                name="captcha_answer"
                required
                placeholder="Ответ"
            >

        </div>

        <div class="honeypot" aria-hidden="true">

            <label>
                Не заполняйте это поле

                <input
                    name="website"
                    tabindex="-1"
                    autocomplete="off"
                >
            </label>

        </div>

        <button class="btn btn-primary">
            Отправить сообщение →
        </button>

    </form>

</div>