<template>
    <Transition name="notification">
        <aside v-if="article" class="article-notification" role="status" aria-live="polite">
            <div>
                <strong>Добавлена новая статья</strong>
                <a :href="article.url">{{ article.title }}</a>
            </div>
            <button type="button" aria-label="Закрыть уведомление" @click="article = null">
                &times;
            </button>
        </aside>
    </Transition>
</template>

<script setup>
import { onBeforeUnmount, onMounted, ref } from 'vue';

const article = ref(null);
const channelName = 'articles';
const onNewArticle = (event) => {
    article.value = event.article;
};

onMounted(() => {
    window.Echo?.channel(channelName).listen('.NewArticleEvent', onNewArticle);
});

onBeforeUnmount(() => {
    window.Echo?.leaveChannel(channelName);
});
</script>

<style scoped>
.article-notification {
    position: fixed;
    top: 1.25rem;
    right: 1.25rem;
    z-index: 1000;
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    max-width: min(28rem, calc(100vw - 2.5rem));
    padding: 1rem 1.25rem;
    color: #f8fafc;
    background: #312e81;
    border: 1px solid #818cf8;
    border-radius: 0.75rem;
    box-shadow: 0 12px 32px rgb(15 23 42 / 35%);
}

.article-notification div {
    display: grid;
    gap: 0.35rem;
}

.article-notification a {
    color: #c7d2fe;
}

.article-notification button {
    padding: 0;
    color: inherit;
    font-size: 1.5rem;
    line-height: 1;
    background: transparent;
    border: 0;
    cursor: pointer;
}

.notification-enter-active,
.notification-leave-active {
    transition: opacity 0.2s ease, transform 0.2s ease;
}

.notification-enter-from,
.notification-leave-to {
    opacity: 0;
    transform: translateY(-0.5rem);
}
</style>
