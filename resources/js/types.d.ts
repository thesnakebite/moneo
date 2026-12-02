import '@inertiajs/core'

declare module '@inertiajs/core' {
    export interface InertiaConfig {
        sharedPageProps: {
            user: {
                user: {
                    name: string
                    email: string
                    avatar_url: string | null
                } | null
                subscribed: boolean
                plan: string | null
            } | null,
            contactEmail: string,
        }
        flashDataType: {
            success?: string
            error?: string
            subscribed?: boolean
            undo?: string
        }
    }
}
