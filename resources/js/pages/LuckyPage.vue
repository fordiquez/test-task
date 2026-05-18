<script setup>
import { router } from '@inertiajs/vue3'
import { ref } from 'vue'

const props = defineProps({
    token: String,
    result: Object,
    history: Array,
})

const currentResult = ref(
    props.result
)

const currentHistory = ref(
    props.history ?? []
)

const play = () => {
    router.post(
        `/page/${props.token}/play`,
        {},
        {
            preserveScroll: true,
            preserveState: true,
            onSuccess: (page) => {
                currentResult.value = page.props.result
                currentHistory.value = page.props.history
            },
        }
    )
}

const loadHistory = () => {
    router.get(
        `/page/${props.token}/history`,
        {},
        {
            preserveScroll: true,
            preserveState: true,
            only: ['history'],
        }
    )
}

const regenerate = () => {
    router.post(
        `/page/${props.token}/regenerate`
    )
}

const deactivate = () => {
    router.post(
        `/page/${props.token}/deactivate`
    )
}
</script>
<template>
    <div>

        <h1>
            Lucky page
        </h1>

        <p>
            Token:
            {{ token }}
        </p>

        <div>

            <button
                @click="play"
            >
                Imfeelinglucky
            </button>

            <button
                @click="loadHistory"
            >
                History
            </button>

            <button
                @click="regenerate"
            >
                Regenerate link
            </button>

            <button
                @click="deactivate"
            >
                Deactivate
            </button>

        </div>

        <div
            v-if="currentResult"
        >

            <h2>
                Result
            </h2>

            <p>
                Random:
                {{
                    currentResult.random_number
                }}
            </p>

            <p>
                Status:
                {{
                    currentResult.result
                }}
            </p>

            <p>
                Win amount:
                {{
                    currentResult.amount
                }}
            </p>

        </div>

        <div>

            <h2>
                Last 3 results
            </h2>

            <div
                v-for="item in currentHistory"
                :key="item.id"
            >

                {{ item.random_number }}
                /

                {{ item.result }}

                /

                {{ item.amount }}

            </div>

        </div>

    </div>
</template>
