<template>
    <div class="flex min-h-screen bg-white">

        <!-- PAINEL ESQUERDO -->
        <div class="hidden w-145 shrink-0 bg-emerald-950 lg:block">
            <div class="flex h-full flex-col justify-between px-12 py-10">
                <img src="/images/brand/realizze-logo.png" alt="Realizze" class="h-10 w-auto self-start" />

                <blockquote class="flex flex-col gap-6">
                    <p class="font-serif text-[44px] leading-14 font-medium tracking-[-0.01em] text-balance text-emerald-50 italic">“Organize suas finanças, acompanhe seus gastos e conquiste seus objetivos.”</p>
                    <div class="h-px w-12 shrink-0 bg-amber-300"></div>
                    <p class="max-w-90 text-sm leading-6 text-emerald-100/80">Controle total do seu dinheiro, em um só lugar.</p>
                </blockquote>

                <p class="text-sm text-emerald-100/60 italic">© 2026 Realizze. Todos os direitos reservados.</p>
            </div>
        </div>

        <!-- FORMULÁRIO -->
        <div class="flex w-full flex-1 items-center justify-center bg-white px-6 py-16 lg:px-20">
            <div class="flex w-full max-w-120 flex-col gap-10">
                <div class="flex items-center justify-center rounded-2xl bg-emerald-950 py-5 lg:hidden">
                    <img src="/images/brand/realizze-logo.png" alt="Realizze" class="h-9 w-auto" />
                </div>

                <div class="flex flex-col gap-2">
                    <span class="text-xs leading-4 font-medium tracking-widest text-emerald-700 uppercase">Suas finanças, sob controle</span>
                    <h1 class="text-onyx-900 text-2xl leading-8 font-extrabold tracking-[-0.02em] lg:text-3xl lg:leading-10">Entre na sua conta</h1>
                    <p class="text-onyx-600 text-sm leading-5"> Acompanhe seus gastos, receitas e metas de onde você parou.</p>
                </div>

                <form action="#entrar" method="post" class="flex flex-col gap-5">
                    <div class="flex flex-col gap-2">
                        <label for="email" class="text-onyx-600 block text-xs leading-4 font-medium tracking-widest uppercase">
                            E-mail
                        </label>
                        <input type="email" placeholder="seu@email.com" class="border-onyx-200 text-onyx-900 placeholder:text-onyx-400 w-full rounded-lg border bg-white p-4 text-[15px] leading-4.5 shadow-xs focus:border-emerald-600  focus:ring-emerald-600/15 focus:outline-hidden" />
                    </div>

                    <div class="flex flex-col gap-2">
                        <label for="password" class="text-onyx-600 block text-xs leading-4 font-medium tracking-widest uppercase">Senha</label>
                        <input type="password" placeholder="••••••••"  class="border-onyx-200 text-onyx-900 placeholder:text-onyx-400 w-full rounded-lg border bg-white p-4 text-[15px] leading-4.5 shadow-xs focus:border-emerald-600  focus:ring-emerald-600/15 focus:outline-hidden"/>
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="flex cursor-pointer items-center gap-2">
                            <input type="checkbox" name="remember" class="border-onyx-300 size-4 rounded-sm text-emerald-700 focus:ring-emerald-600/30 focus:ring-offset-0" />
                            <span class="text-onyx-600 text-sm leading-4">Lembrar-me</span>
                        </label>

                        <a href="#esqueci" class="text-sm leading-5 font-medium text-emerald-700 hover:text-emerald-600 hover:underline">
                            Esqueceu a senha?
                        </a>
                    </div>

                    <button type="submit" class="mt-2 w-full rounded-lg bg-emerald-700 px-4 py-4 text-[15px] leading-4.5 font-semibold text-white transition-colors hover:bg-emerald-600 focus-visible:ring-4 focus-visible:ring-emerald-600/30 focus-visible:outline-none" >
                        Entrar
                    </button>
                </form>

                <p class="text-onyx-500 text-center text-xs leading-4">
                    Ao fazer login, você concorda com nossos <br />
                    <a href="#termos" class="hover:text-onyx-900 underline underline-offset-2">
                        Termos de Uso e Política de Privacidade
                    </a>.
                </p>
            </div>
        </div>
    </div>
</template>
