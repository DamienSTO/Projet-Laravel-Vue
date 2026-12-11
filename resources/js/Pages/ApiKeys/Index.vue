<template>
    <AppLayout title="Clés API">
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Mes clés API
                </h2>
                <Link
                    :href="route('api-keys.create')"
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                >
                    Créer une clé API
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
             <div v-if="newKey" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
             Voici votre nouvelle clé API, copiez-la maintenant, elle ne sera plus affichée :
             <div class="font-mono font-bold break-all mt-2">{{ newKey }}</div>
             </div>
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <div v-if="apiKeys.length === 0" class="text-gray-500">
                        Aucune clé API
                    </div>
                    <div
                        v-for="apiKey in apiKeys"
                        :key="apiKey.uuid"
                        class="mb-2"
                    >
                        {{ apiKey.name }} - 
                        créée le {{ new Date(apiKey.created_at).toLocaleDateString() }} -
                        <Link
                            :href="route('api-keys.edit', { api_key: apiKey.uuid })"
                            class="text-blue-500"
                        >
                            Modifier
                        </Link> -
                        <Link
                            :href="route('api-keys.destroy', { api_key: apiKey.uuid })"
                            as="button"
                            method="delete"
                            class="text-red-500"
                            preserve-scroll
                        >
                            Supprimer
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script>
    import AppLayout from '@/Layouts/AppLayout.vue';

    export default {
        name: 'Index',
        props: {
            apiKeys: Array,
            newKey: String,
        },
        components: {
            AppLayout,
        },
    }
</script>
