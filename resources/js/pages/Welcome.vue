
<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { dashboard, login, register } from '@/routes';

const page = usePage();

const dashboardUrl = computed(() =>
    page.props.currentTeam
        ? dashboard(page.props.currentTeam.slug).url
        : '/',
);

const stars = Array.from({ length: 90 }, (_, index) => ({
    id: index,
    left: `${(index * 37.7 + 13) % 100}%`,
    top: `${(index * 61.3 + 7) % 100}%`,
    delay: `${(index % 9) * 0.45}s`,
    duration: `${2 + (index % 5)}s`,
    size: index % 8 === 0 ? '3px' : '2px',
}));
</script>

<template>
    <Head title="MINDTRACE — исследуй свои идеи">
        <meta
            name="description"
            content="MINDTRACE — пространство для визуализации идей, знаний и мыслей."
        />
    </Head>

    <main class="landing">
        <div class="ambient ambient-one"></div>
        <div class="ambient ambient-two"></div>
        <div class="ambient ambient-three"></div>

        <div class="stars">
            <span
                v-for="star in stars"
                :key="star.id"
                class="star"
                :style="{
                    left: star.left,
                    top: star.top,
                    animationDelay: star.delay,
                    animationDuration: star.duration,
                    width: star.size,
                    height: star.size,
                }"
            ></span>
        </div>

        <header class="topbar">
            <Link href="/" class="brand">
                <span class="brand-icon">
                    <svg viewBox="0 0 40 40" fill="none">
                        <circle
                            cx="20"
                            cy="20"
                            r="4"
                            fill="currentColor"
                        />
                        <ellipse
                            cx="20"
                            cy="20"
                            rx="16"
                            ry="7"
                            transform="rotate(-35 20 20)"
                            stroke="currentColor"
                            stroke-width="1.5"
                        />
                        <circle
                            cx="31"
                            cy="12"
                            r="2.5"
                            fill="#A78BFA"
                        />
                    </svg>
                </span>

                <span>MINDTRACE</span>
            </Link>

            <nav class="navigation">
                <a href="#features">Возможности</a>
                <a href="#about">О проекте</a>

                <template v-if="$page.props.auth.user">
                    <Link :href="dashboardUrl" class="nav-button">
                        Открыть приложение
                        <span>↗</span>
                    </Link>
                </template>

                <template v-else>
                    <Link :href="login()" class="login-link">
                        Войти
                    </Link>

                    <Link :href="register()" class="nav-button">
                        Начать бесплатно
                        <span>↗</span>
                    </Link>
                </template>
            </nav>
        </header>

        <section class="hero">
            <div class="hero-content">
                <div class="status-label">
                    <span class="status-dot"></span>
                    YOUR UNIVERSE OF IDEAS
                </div>

                <h1>
                    Твои мысли.
                    <br />
                    <span>Твоя вселенная.</span>
                </h1>

                <p class="hero-description">
                    Преврати хаос мыслей в красивую систему знаний.
                    Создавай связи между идеями, исследуй новые
                    направления и строй собственную вселенную.
                </p>

                <div class="hero-actions">
                    <Link
                        v-if="$page.props.auth.user"
                        :href="dashboardUrl"
                        class="primary-button"
                    >
                        Открыть пространство
                        <span>→</span>
                    </Link>

                    <Link
                        v-else
                        :href="register()"
                        class="primary-button"
                    >
                        Создать свою вселенную
                        <span>→</span>
                    </Link>

                    <a href="#features" class="secondary-button">
                        Исследовать
                        <span>↓</span>
                    </a>
                </div>

                <div class="hero-note">
                    <span class="note-line"></span>
                    <span>ОДНА МЫСЛЬ МОЖЕТ ИЗМЕНИТЬ ВСЁ</span>
                </div>
            </div>

            <div class="universe">
                <div class="orbit orbit-one"></div>
                <div class="orbit orbit-two"></div>
                <div class="orbit orbit-three"></div>

                <div class="connection connection-one"></div>
                <div class="connection connection-two"></div>
                <div class="connection connection-three"></div>
                <div class="connection connection-four"></div>

                <div class="planet planet-main">
                    <div class="planet-core"></div>
                    <div class="planet-glow"></div>
                    <span class="planet-label">IDEA</span>
                </div>

                <div class="planet planet-purple">
                    <span></span>
                    <small>CREATIVITY</small>
                </div>

                <div class="planet planet-blue">
                    <span></span>
                    <small>KNOWLEDGE</small>
                </div>

                <div class="planet planet-pink">
                    <span></span>
                    <small>PROJECTS</small>
                </div>

                <div class="planet planet-small">
                    <span></span>
                </div>

                <div class="universe-caption">
                    <span class="caption-dot"></span>
                    YOUR MIND MAP
                </div>
            </div>
        </section>

        <section id="features" class="features">
            <div class="section-heading">
                <span>ВОЗМОЖНОСТИ</span>
                <h2>Мысли обретают форму.</h2>
                <p>
                    Не просто записывай идеи. Создавай между ними связи.
                </p>
            </div>

            <div class="feature-grid">
                <article class="feature-card">
                    <div class="feature-icon purple-icon">✳</div>
                    <h3>Визуальное мышление</h3>
                    <p>
                        Представляй свои идеи в виде интерактивной
                        карты, где каждый элемент имеет своё место.
                    </p>
                </article>

                <article class="feature-card">
                    <div class="feature-icon blue-icon">⌘</div>
                    <h3>Связи между идеями</h3>
                    <p>
                        Объединяй мысли, находи закономерности
                        и открывай неожиданные взаимосвязи.
                    </p>
                </article>

                <article class="feature-card">
                    <div class="feature-icon pink-icon">◈</div>
                    <h3>Твои проекты</h3>
                    <p>
                        Создавай отдельные пространства для обучения,
                        работы, планирования и творчества.
                    </p>
                </article>
            </div>
        </section>

        <section id="about" class="about">
            <div class="about-line"></div>
            <p>
                MINDTRACE — пространство, в котором
                <span>идеи становятся системой.</span>
            </p>
        </section>

        <footer class="footer">
            <Link href="/" class="footer-brand">MINDTRACE</Link>
            <span>EXPLORE YOUR MIND · 2026</span>
            <span>MADE FOR THINKERS</span>
        </footer>
    </main>
</template>

<style scoped>
.landing {
    position: relative;
    min-height: 100vh;
    overflow: hidden;
    color: #f4f1ff;
    background: #080914;
    font-family: 'Instrument Sans', sans-serif;
}

.landing::before {
    position: absolute;
    inset: 0;
    z-index: 0;
    pointer-events: none;
    content: '';
    opacity: 0.15;
    background-image:
        linear-gradient(rgba(255,255,255,.025) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,.025) 1px, transparent 1px);
    background-size: 65px 65px;
    mask-image: linear-gradient(to bottom, black, transparent 85%);
}

.ambient {
    position: absolute;
    width: 500px;
    height: 500px;
    border-radius: 50%;
    filter: blur(130px);
    pointer-events: none;
    opacity: .18;
}

.ambient-one {
    top: 5%;
    left: -250px;
    background: #6534d8;
}

.ambient-two {
    top: 10%;
    right: -200px;
    background: #155bd7;
}

.ambient-three {
    top: 65%;
    left: 35%;
    background: #7228a8;
    opacity: .09;
}

.stars {
    position: absolute;
    inset: 0;
    overflow: hidden;
    pointer-events: none;
}

.star {
    position: absolute;
    border-radius: 50%;
    background: #fff;
    box-shadow: 0 0 8px rgba(167,139,250,.9);
    opacity: .45;
    animation: twinkle 4s ease-in-out infinite;
}

@keyframes twinkle {
    0%, 100% { opacity: .2; transform: scale(.7); }
    50% { opacity: .95; transform: scale(1.3); }
}

.topbar {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: space-between;
    max-width: 1400px;
    margin: auto;
    padding: 28px 7%;
    border-bottom: 1px solid rgba(255,255,255,.07);
}

.brand {
    display: flex;
    align-items: center;
    gap: 11px;
    color: #fff;
    font-size: 17px;
    font-weight: 800;
    letter-spacing: 3px;
    text-decoration: none;
}

.brand-icon {
    width: 35px;
    height: 35px;
    color: #a78bfa;
}

.navigation {
    display: flex;
    align-items: center;
    gap: 32px;
}

.navigation a {
    color: #a7a5bb;
    font-size: 13px;
    text-decoration: none;
    transition: color .2s;
}

.navigation a:hover {
    color: white;
}

.navigation .nav-button {
    padding: 12px 19px;
    border: 1px solid rgba(167,139,250,.4);
    border-radius: 8px;
    color: white;
    background: rgba(124,58,237,.13);
}

.nav-button span {
    margin-left: 8px;
    color: #c4b5fd;
}

.hero {
    position: relative;
    z-index: 1;
    display: grid;
    grid-template-columns: 1.05fr .95fr;
    align-items: center;
    max-width: 1400px;
    min-height: 660px;
    margin: auto;
    padding: 65px 7% 85px;
}

.hero-content {
    position: relative;
    z-index: 2;
}

.status-label {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 9px 13px;
    border: 1px solid rgba(167,139,250,.2);
    border-radius: 30px;
    color: #b7a6ec;
    background: rgba(124,58,237,.09);
    font-size: 10px;
    letter-spacing: 2px;
}

.status-dot, .caption-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #a78bfa;
    box-shadow: 0 0 12px #a78bfa;
}

.hero h1 {
    margin-top: 30px;
    font-size: clamp(46px, 5.5vw, 78px);
    font-weight: 700;
    line-height: 1.08;
    letter-spacing: -4px;
}

.hero h1 span {
    color: transparent;
    background: linear-gradient(100deg, #c4b5fd, #818cf8 55%, #67e8f9);
    background-clip: text;
}

.hero-description {
    max-width: 490px;
    margin-top: 25px;
    color: #a09eb4;
    font-size: 16px;
    line-height: 1.9;
}

.hero-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 15px;
    margin-top: 35px;
}

.primary-button, .secondary-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 22px;
    padding: 16px 23px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    transition: .25s ease;
}

.primary-button {
    color: white;
    background: linear-gradient(110deg, #7445d8, #5366d9);
    box-shadow: 0 8px 35px rgba(105,74,220,.23);
}

.primary-button:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 40px rgba(105,74,220,.4);
}

.secondary-button {
    border: 1px solid rgba(255,255,255,.12);
    color: #c5c2d7;
    background: rgba(255,255,255,.025);
}

.secondary-button:hover {
    border-color: #9580e9;
    color: white;
}

.hero-note {
    display: flex;
    align-items: center;
    gap: 13px;
    margin-top: 60px;
    color: #68677f;
    font-size: 9px;
    letter-spacing: 2px;
}

.note-line {
    width: 32px;
    height: 1px;
    background: #8b70dc;
}

.universe {
    position: relative;
    width: min(100%, 510px);
    aspect-ratio: 1;
    margin: auto;
}

.orbit {
    position: absolute;
    top: 50%;
    left: 50%;
    border: 1px solid rgba(167,139,250,.16);
    border-radius: 50%;
    transform: translate(-50%, -50%);
}

.orbit-one { width: 38%; height: 38%; }
.orbit-two { width: 66%; height: 66%; }
.orbit-three { width: 94%; height: 94%; }

.connection {
    position: absolute;
    top: 50%;
    left: 50%;
    height: 1px;
    transform-origin: left;
    background: linear-gradient(90deg, rgba(167,139,250,.8), transparent);
}

.connection-one { width: 36%; transform: rotate(-40deg); }
.connection-two { width: 33%; transform: rotate(145deg); }
.connection-three { width: 38%; transform: rotate(35deg); }
.connection-four { width: 34%; transform: rotate(220deg); }

.planet {
    position: absolute;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
}

.planet-main {
    top: 50%;
    left: 50%;
    width: 100px;
    height: 100px;
    color: white;
    background: radial-gradient(circle at 35% 30%, #bba6ff, #7448d6 50%, #24114f 100%);
    box-shadow: 0 0 35px rgba(139,92,246,.6), 0 0 100px rgba(109,40,217,.3);
    transform: translate(-50%, -50%);
}

.planet-core {
    position: absolute;
    inset: 9px;
    border: 1px solid rgba(255,255,255,.35);
    border-radius: 50%;
}

.planet-glow {
    position: absolute;
    inset: -18px;
    border: 1px solid rgba(167,139,250,.4);
    border-radius: 50%;
    animation: pulse 4s ease-in-out infinite;
}

.planet-label {
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2px;
}

@keyframes pulse {
    0%, 100% { transform: scale(.9); opacity: .3; }
    50% { transform: scale(1.15); opacity: .8; }
}

.planet-purple {
    top: 16%;
    left: 65%;
}

.planet-blue {
    top: 69%;
    left: 78%;
}

.planet-pink {
    top: 77%;
    left: 18%;
}

.planet-small {
    top: 22%;
    left: 15%;
}

.planet-purple span, .planet-blue span,
.planet-pink span, .planet-small span {
    display: block;
    width: 18px;
    height: 18px;
    border-radius: 50%;
}

.planet-purple span {
    background: #a78bfa;
    box-shadow: 0 0 25px #8b5cf6;
}

.planet-blue span {
    background: #67c9fa;
    box-shadow: 0 0 25px #38bdf8;
}

.planet-pink span {
    background: #e9a4fc;
    box-shadow: 0 0 25px #d946ef;
}

.planet-small span {
    width: 10px;
    height: 10px;
    background: #c4b5fd;
    box-shadow: 0 0 15px #a78bfa;
}

.planet small {
    position: absolute;
    top: 27px;
    color: #aaa5c5;
    font-size: 8px;
    letter-spacing: 1px;
    white-space: nowrap;
}

.universe-caption {
    position: absolute;
    right: 0;
    bottom: 2%;
    display: flex;
    align-items: center;
    gap: 9px;
    color: #77738e;
    font-size: 9px;
    letter-spacing: 2px;
}

.features {
    position: relative;
    z-index: 1;
    padding: 90px 7% 110px;
    border-top: 1px solid rgba(255,255,255,.07);
    background: rgba(12,12,28,.55);
}

.section-heading {
    max-width: 1400px;
    margin: 0 auto 45px;
    text-align: center;
}

.section-heading > span {
    color: #a78bfa;
    font-size: 10px;
    letter-spacing: 3px;
}

.section-heading h2 {
    margin-top: 16px;
    font-size: clamp(30px, 4vw, 44px);
    font-weight: 600;
    letter-spacing: -1.5px;
}

.section-heading p {
    margin-top: 12px;
    color: #85839a;
    font-size: 14px;
}

.feature-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    max-width: 1200px;
    margin: auto;
}

.feature-card {
    padding: 30px;
    border: 1px solid rgba(255,255,255,.08);
    border-radius: 13px;
    background: linear-gradient(145deg, rgba(255,255,255,.045), rgba(255,255,255,.012));
    transition: .25s ease;
}

.feature-card:hover {
    transform: translateY(-5px);
    border-color: rgba(167,139,250,.35);
    background: rgba(124,58,237,.07);
}

.feature-icon {
    display: grid;
    width: 43px;
    height: 43px;
    place-items: center;
    border-radius: 11px;
    font-size: 22px;
}

.purple-icon { color: #c4b5fd; background: rgba(139,92,246,.16); }
.blue-icon { color: #7dd3fc; background: rgba(56,189,248,.13); }
.pink-icon { color: #f0abfc; background: rgba(217,70,239,.13); }

.feature-card h3 {
    margin-top: 24px;
    font-size: 17px;
    font-weight: 600;
}

.feature-card p {
    margin-top: 12px;
    color: #9290a7;
    font-size: 13px;
    line-height: 1.8;
}

.about {
    position: relative;
    z-index: 1;
    padding: 90px 20px;
    text-align: center;
}

.about-line {
    width: 45px;
    height: 2px;
    margin: 0 auto 28px;
    background: #9b7bea;
    box-shadow: 0 0 15px #8b5cf6;
}

.about p {
    color: #aaa6bd;
    font-size: clamp(18px, 3vw, 28px);
}

.about p span {
    color: #c4b5fd;
}

.footer {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding: 27px 7%;
    border-top: 1px solid rgba(255,255,255,.07);
    color: #65637a;
    font-size: 9px;
    letter-spacing: 1.5px;
}

.footer-brand {
    color: #c4b5fd;
    font-weight: 800;
    letter-spacing: 2px;
    text-decoration: none;
}

@media (max-width: 900px) {
    .hero {
        grid-template-columns: 1fr;
        gap: 40px;
        padding-top: 75px;
    }

    .hero-content {
        text-align: center;
    }

    .hero-description {
        margin-right: auto;
        margin-left: auto;
    }

    .hero-actions, .hero-note {
        justify-content: center;
    }

    .universe {
        max-width: 440px;
    }
}

@media (max-width: 650px) {
    .topbar {
        padding: 20px 5%;
    }

    .navigation {
        gap: 13px;
    }

    .navigation > a:not(.nav-button),
    .navigation .login-link {
        display: none;
    }

    .navigation .nav-button {
        padding: 10px 12px;
        font-size: 11px;
    }

    .hero {
        min-height: auto;
        padding: 80px 6% 65px;
    }

    .hero h1 {
        font-size: 48px;
        letter-spacing: -2.5px;
    }

    .hero-description {
        font-size: 14px;
    }

    .universe {
        width: 100%;
    }

    .planet-main {
        width: 75px;
        height: 75px;
    }

    .feature-grid {
        grid-template-columns: 1fr;
    }

    .features {
        padding: 70px 6%;
    }

    .footer {
        flex-direction: column;
        text-align: center;
    }
}

@media (prefers-reduced-motion: reduce) {
    *, *::before, *::after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
    }
}
</style>
