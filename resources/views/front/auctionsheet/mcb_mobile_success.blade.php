<style>
    body, html {
        margin: 0;
        padding: 0;
        height: 100%;
    }

    .center-page {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        text-align: center;
        padding: 16px;
        background-color: #ffffff;
    }

    .center-page h1 {
        font-size: 3rem;
        font-weight: bold;
        color: #000;
        margin-bottom: 1rem;
    }

    .center-page p {
        font-size: 1.25rem;
        color: #333;
        max-width: 600px;
        line-height: 1.6;
    }

    @media (max-width: 600px) {
        .center-page h1 {
            font-size: 2rem;
        }

        .center-page p {
            font-size: 1rem;
        }
    }
</style>

<div class="center-page">
    <div>
        <img src="{{ asset('images/congrats.png') }}" alt="Success">
        <h1>Congratulations!</h1>
        <p>
            Our Customer Support team will be sending you the auction sheet shortly.<br>
            If you have any questions, please contact us at <strong>042 1111 09473</strong>.
        </p>
    </div>
</div>
