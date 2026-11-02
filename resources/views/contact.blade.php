@extends('layout.app')
@section('content')
    <section class="mt-6 px-4 md:px-8">
        <div class="grid lg:grid-cols-2 gap-8 items-start max-w-7xl max-lg:max-w-3xl mx-auto">
            <div class="bg-gray-50 rounded-lg p-6 shadow-xs border border-slate-300">
                <h2 class="text-3xl font-bold text-slate-900 mb-4">Get in touch</h2>
                <p class="text-slate-600 text-base leading-relaxed">Feel free to contact us and we
                    will
                    get back to you as soon as possible</p>

                <form class="mt-8 space-y-4">
                    <div>
                        <label for="name" class="mb-2 text-slate-900 font-medium text-sm inline-block">Name</label>
                        <input type="text" id="name" name="name" placeholder="John doe"
                            class="px-3 py-2.5 text-sm text-slate-900 w-full rounded-md bg-white outline-1 -outline-offset-1 outline-slate-300 focus:outline-2 focus:-outline-offset-2 focus:outline-blue-600" />
                    </div>
                    <div>
                        <label for="email" class="mb-2 text-slate-900 font-medium text-sm inline-block">Email</label>
                        <input type="email" id="email" name="email" placeholder="john@readymadeui.com"
                            class="px-3 py-2.5 text-sm text-slate-900 w-full rounded-md bg-white outline-1 -outline-offset-1 outline-slate-300 focus:outline-2 focus:-outline-offset-2 focus:outline-blue-600" />
                    </div>
                    <div>
                        <label for="phone" class="mb-2 text-slate-900 font-medium text-sm inline-block">Phone
                            number</label>
                        <input type="number" name="phone" placeholder="+11800-259-854"
                            class="px-3 py-2.5 text-sm text-slate-900 w-full rounded-md bg-white outline-1 -outline-offset-1 outline-slate-300 focus:outline-2 focus:-outline-offset-2 focus:outline-blue-600" />
                    </div>
                    <div>
                        <label for="message" class="mb-2 text-slate-900 font-medium text-sm inline-block">Message</label>
                        <textarea placeholder="Write message" rows="5" type="text" id="message" name="message"
                            class="px-3 py-2.5 text-sm text-slate-900 w-full rounded-md bg-white outline-1 -outline-offset-1 outline-slate-300 focus:outline-2 focus:-outline-offset-2 focus:outline-blue-600"></textarea>
                    </div>

                    <button type="submit"
                        class="w-full mt-2 py-2.5 px-4 text-sm rounded-md font-semibold cursor-pointer text-white border border-blue-600 bg-blue-600 hover:bg-blue-700 transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500">Send
                        message</button>
                </form>
            </div>

            <div class="space-y-8">
                <div class="bg-white rounded-lg p-6 shadow-xs border border-slate-300">
                    <h3 class="text-lg font-semibold text-slate-900 mb-8">Contact Information</h3>

                    <div class="space-y-6">

                        <div class="flex items-start space-x-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="size-5 fill-blue-700" viewBox="0 0 32 32"
                                aria-hidden="true">
                                <path
                                    d="M22.56 30a5.2 5.2 0 0 1-2-.41A34.53 34.53 0 0 1 2.4 11.42a5 5 0 0 1 1.06-5.51l3-3a3 3 0 0 1 4.24 0l3.53 3.53a3 3 0 0 1 0 4.24l-1.63 1.65a12.54 12.54 0 0 0 7.07 7.07l1.68-1.67a3 3 0 0 1 4.24 0l3.53 3.53a3 3 0 0 1 0 4.24l-3 3a5 5 0 0 1-3.56 1.5M8.62 4a1 1 0 0 0-.71.29l-3 3a3 3 0 0 0-.64 3.31 32.47 32.47 0 0 0 17.1 17.16 3 3 0 0 0 3.31-.64l3-3a1 1 0 0 0 0-1.42l-3.54-3.53a1 1 0 0 0-1.41 0l-2.12 2.12a1 1 0 0 1-1 .24 14.42 14.42 0 0 1-9.12-9.12 1 1 0 0 1 .24-1l2.12-2.12a1 1 0 0 0 .29-.71 1 1 0 0 0-.29-.7L9.33 4.29A1 1 0 0 0 8.62 4"
                                    data-original="#000000" />
                            </svg>
                            <div>
                                <h4 class="font-semibold text-blue-700 text-sm mb-2">Phone Number</h4>
                                <p class="text-slate-600 text-sm">+62 82259831029</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="size-5 text-blue-700 fill-blue-700"
                                viewBox="0 0 512 512" aria-hidden="true">
                                <path
                                    d="M467 76H45C20.137 76 0 96.262 0 121v270c0 24.885 20.285 45 45 45h422c24.655 0 45-20.03 45-45V121c0-24.694-20.057-45-45-45m-6.302 30L287.82 277.967c-8.5 8.5-19.8 13.18-31.82 13.18s-23.32-4.681-31.848-13.208L51.302 106zM30 384.894V127.125L159.638 256.08zM51.321 406l129.587-128.763 22.059 21.943c14.166 14.166 33 21.967 53.033 21.967s38.867-7.801 53.005-21.939l22.087-21.971L460.679 406zM482 384.894 352.362 256.08 482 127.125z"
                                    data-original="#000000" />
                            </svg>
                            <div>
                                <h4 class="font-semibold text-blue-700 text-sm mb-2">Email Address</h4>
                                <p class="text-slate-600 text-sm">pieter@gmail.com</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </section>
@endsection