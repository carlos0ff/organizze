<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { ArrowRight, Eye, EyeOff, Loader2, Lock, Mail } from 'lucide-vue-next';
import { ref } from 'vue';

// Ilustração (Unsplash+). Em produção, baixe e sirva de public/images
const illustration =
    'https://plus.unsplash.com/premium_vector-1769172546513-6ed37d36a131?q=80&w=880&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D';

// Precisa existir em public/images/brand/realizze-logo.png
const logo = '/images/brand/realizze-logo.png';

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const showPassword = ref(false);

const submit = () => {
    form.post('/login', {
        onFinish: () => form.reset('password'),
    });
};

const fieldWrapper =
    'flex w-full items-center gap-2.5 rounded-lg border bg-white p-4 shadow-xs transition-[border-color,box-shadow] duration-200 ease-out focus-within:border-emerald-600 focus-within:ring-4 focus-within:ring-emerald-600/15';

const fieldInput =
    'w-full border-0 bg-transparent p-0 text-[15px] leading-4.5 text-onyx-900 placeholder:text-onyx-400 focus:ring-0 focus:outline-hidden disabled:cursor-not-allowed disabled:text-onyx-300';

const fieldLabel =
    'block font-sans text-xs leading-4 font-medium tracking-widest text-onyx-600 uppercase';
</script>

<template>
    <div class="flex min-h-screen">
        <!-- PAINEL ESQUERDO: verde escuro sólido -->
        <div class="hidden w-145 shrink-0 bg-emerald-950 lg:block">
            <div class="flex h-full flex-col gap-8 px-12 py-10">
                <img :src="logo" alt="Realizze" class="h-10 w-auto shrink-0 self-start" />

                <blockquote class="flex shrink-0 flex-col gap-6 pt-6">
                    <p
                        class="font-serif text-[44px] leading-14 font-medium tracking-[-0.01em] text-balance text-emerald-50 italic"
                    >
                        “Organize suas finanças, acompanhe seus gastos e conquiste seus objetivos.”
                    </p>

                    <div class="h-px w-12 shrink-0 bg-amber-300"></div>

                    <p class="max-w-90 text-sm leading-6 text-emerald-100/80">
                        Controle total do seu dinheiro, em um só lugar.
                    </p>
                </blockquote>

                <!-- ilustração: ocupa toda a largura útil do painel -->
                <div class="flex min-h-0 flex-1 items-center justify-center">
                    <img
                        :src="illustration"
                        alt="Ilustração de uma pessoa controlando suas finanças"
                        loading="lazy"
                        class="max-h-full w-full object-contain"
                    />
                </div>

                <p class="shrink-0 font-sans text-sm text-emerald-100/60 italic">
                    © {{ new Date().getFullYear() }} Realizze. Todos os direitos reservados.
                </p>
            </div>
        </div>

        <!-- LADO DO FORMULÁRIO: verde claro sólido -->
        <div class="flex w-full flex-1 items-center justify-center bg-emerald-100 px-6 py-16 lg:px-20">
            <div class="flex w-full max-w-120 flex-col gap-10">
                <!-- logo mobile, sobre faixa verde para funcionar com logo claro -->
                <div class="flex items-center justify-center rounded-2xl bg-emerald-950 py-5 lg:hidden">
                    <img :src="logo" alt="Realizze" class="h-9 w-auto" />
                </div>

                <div class="flex flex-col gap-2">
                    <span class="text-xs leading-4 font-medium tracking-widest text-emerald-800 uppercase">
                        Bem-vindo de volta
                    </span>
                    <h1
                        class="text-onyx-900 text-2xl leading-8 font-extrabold tracking-[-0.02em] lg:text-3xl lg:leading-10"
                    >
                        Acesse sua conta
                    </h1>
                    <p class="text-onyx-600 text-sm leading-5">
                        Continue de onde parou na plataforma.
                    </p>
                </div>

                <form class="flex flex-col gap-5" novalidate @submit.prevent="submit">
                    <!-- E-mail -->
                    <div class="flex flex-col gap-2">
                        <label for="email" :class="fieldLabel">E-mail</label>
                        <div
                            :class="[
                                fieldWrapper,
                                form.errors.email ? 'border-red-400' : 'border-emerald-300',
                            ]"
                        >
                            <Mail class="text-onyx-400 size-4 shrink-0" aria-hidden="true" />
                            <input
                                id="email"
                                v-model="form.email"
                                type="email"
                                name="email"
                                placeholder="seu@email.com"
                                autocomplete="email"
                                autofocus
                                required
                                :aria-invalid="!!form.errors.email"
                                :aria-describedby="form.errors.email ? 'email-error' : undefined"
                                :class="fieldInput"
                            />
                        </div>
                        <p
                            v-if="form.errors.email"
                            id="email-error"
                            class="text-sm text-red-600"
                            role="alert"
                        >
                            {{ form.errors.email }}
                        </p>
                    </div>

                    <!-- Senha -->
                    <div class="flex flex-col gap-2">
                        <label for="password" :class="fieldLabel">Senha</label>
                        <div
                            :class="[
                                fieldWrapper,
                                form.errors.password ? 'border-red-400' : 'border-emerald-300',
                            ]"
                        >
                            <Lock class="text-onyx-400 size-4 shrink-0" aria-hidden="true" />
                            <input
                                id="password"
                                v-model="form.password"
                                :type="showPassword ? 'text' : 'password'"
                                name="password"
                                placeholder="••••••••"
                                autocomplete="current-password"
                                required
                                :aria-invalid="!!form.errors.password"
                                :aria-describedby="form.errors.password ? 'password-error' : undefined"
                                :class="fieldInput"
                            />
                            <button
                                type="button"
                                class="text-onyx-400 hover:text-onyx-900 -m-1 rounded p-1 transition-colors"
                                :aria-label="showPassword ? 'Ocultar senha' : 'Mostrar senha'"
                                :aria-pressed="showPassword"
                                @click="showPassword = !showPassword"
                            >
                                <EyeOff v-if="showPassword" class="size-4" aria-hidden="true" />
                                <Eye v-else class="size-4" aria-hidden="true" />
                            </button>
                        </div>
                        <p
                            v-if="form.errors.password"
                            id="password-error"
                            class="text-sm text-red-600"
                            role="alert"
                        >
                            {{ form.errors.password }}
                        </p>
                    </div>

                    <!-- Lembrar-me + esqueci a senha -->
                    <div class="flex items-center justify-between">
                        <label class="flex cursor-pointer items-center gap-2">
                            <input
                                v-model="form.remember"
                                type="checkbox"
                                name="remember"
                                class="size-4 cursor-pointer rounded-sm border-emerald-400 bg-white text-emerald-700 focus:ring-2 focus:ring-emerald-600/30 focus:ring-offset-0"
                            />
                            <span class="text-onyx-600 text-sm leading-4">Lembrar-me</span>
                        </label>

                        <Link
                            href="/esqueci-minha-senha"
                            class="group relative text-sm leading-5 font-medium text-emerald-800 transition-colors duration-150 hover:text-emerald-700"
                        >
                            <span class="hidden sm:inline">Esqueceu a senha?</span>
                            <span class="sm:hidden">Esqueceu?</span>
                            <span
                                class="absolute -bottom-0.5 left-0 h-px w-0 bg-emerald-700 transition-[width] duration-200 ease-out group-hover:w-full"
                            ></span>
                        </Link>
                    </div>

                    <!-- Enviar -->
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="group mt-2 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-emerald-700 px-4 py-4 text-[15px] leading-4.5 font-semibold text-white shadow-sm shadow-emerald-900/20 transition-all duration-200 hover:bg-emerald-600 focus-visible:ring-4 focus-visible:ring-emerald-600/30 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        <Loader2 v-if="form.processing" class="size-4 animate-spin" aria-hidden="true" />
                        <template v-else>
                            Entrar
                            <ArrowRight
                                class="size-4 transition-transform duration-200 group-hover:translate-x-0.5"
                                aria-hidden="true"
                            />
                        </template>
                    </button>
                </form>

                <!-- Termos -->
                <div class="flex flex-col items-center gap-4">
                    <div class="h-px w-full bg-linear-to-r from-transparent via-emerald-300 to-transparent"></div>
                    <p class="text-onyx-500 text-center text-xs leading-4">
                        Ao fazer login, você concorda com nossos <br />
                        <Link href="/termos" class="hover:text-onyx-900 underline underline-offset-2">
                            Termos de Uso e Política de Privacidade</Link>.
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>
