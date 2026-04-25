<template>
    <div class="shell">
        <nav class="navigation">
            <RouterLink to="/">Форма</RouterLink>
            <RouterLink to="/submissions">Список</RouterLink>
        </nav>

        <main class="content">
            <RouterView />
        </main>
    </div>
</template>

<style scoped>
.shell {
    max-width: 720px;
    margin: 0 auto;
    padding: 32px 16px;
}

.navigation {
    display: flex;
    gap: 12px;
    margin-bottom: 24px;
}

.navigation a {
    padding: 10px 14px;
    border-radius: 8px;
    background: #ffffff;
    border: 1px solid #d1d5db;
}

.navigation a.router-link-active {
    background: #111827;
    border-color: #111827;
    color: #ffffff;
}

.content {
    background: #ffffff;
    border-radius: 12px;
    padding: 24px;
    border: 1px solid #e5e7eb;
}
</style>
