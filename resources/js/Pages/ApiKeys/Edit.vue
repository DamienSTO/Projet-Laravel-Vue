<template>
    <AppLayout title="Clés API">
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Modifier une clé API
                </h2>
                <Link
                    :href="route('api-keys.index')"
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                >
                    Retour
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <form @submit.prevent="submit">
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="name">
                                Nom
                            </label>
                            <input
                                id="name"
                                v-model="form.name"
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                :class="{ 'border-red-500': form.errors.name }"
                                type="text"
                                placeholder="Nom"
                                required
                            >
                            <div class="text-red-500 text-sm">{{ form.errors.name }}</div>
                        </div>

                        <input
                            type="submit"
                            value="Modifier la clé API"
                            class="text-white font-bold py-2 px-4 rounded"
                            :class="[form.processing ? 'bg-gray-500' : 'bg-blue-500 hover:bg-blue-700']"
                            :disabled="form.processing"
                        >
                    </form>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script>
    import AppLayout from '@/Layouts/AppLayout.vue';

    export default {
        name: 'Edit',
        components: {
            AppLayout,
        },
        props: {
            apiKey: Object,
        },
        data() {
            return {
                form: this.$inertia.form({
                    name: this.apiKey.name,
                }),
            }
        },
        methods: {
            submit() {
                this.form.put(route('api-keys.update', { api_key: this.apiKey.uuid }));
            }
        }
    }
</script>
