<template>
    <Header />
    <Breadcumb />
    <div class="container mx-auto pt-[120px] pb-[90px] bg-gray-100">
        <div
            class="flex items-center justify-center bg-gray-100 login-container"
        >
            <div
                class="w-full max-w-md p-6 bg-white rounded-lg shadow-lg login-box"
            >
                <!-- Tab Switch -->
                <div class="flex justify-center gap-3 mb-4 border-b">
                    <button
                        @click="switchTab('login')"
                        :class="{
                            'bg-[#a05c3c] text-white': activeTab === 'login',
                            'text-gray-500': activeTab !== 'login',
                        }"
                        class="px-4 py-2 transition-all duration-300 cursor-pointer focus:outline-none hover:bg-[#a05c3c] hover:text-white"
                    >
                        Đăng nhập
                    </button>
                    <button
                        @click="switchTab('register')"
                        :class="{
                            'bg-[#a05c3c] text-white': activeTab === 'register',
                            'text-gray-500': activeTab !== 'register',
                        }"
                        class="px-4 py-2 transition-all duration-300 cursor-pointer focus:outline-none hover:bg-[#a05c3c] hover:text-white"
                    >
                        Đăng ký
                    </button>
                </div>

                <!-- Login Form -->
                <div v-if="activeTab === 'login'">
                    <h2 class="mb-4 text-2xl font-bold text-center">
                        Đăng nhập
                    </h2>
                    <form @submit.prevent="login" @keydown.enter="login">
                        <div class="mb-4 form-group">
                            <label
                                for="email"
                                class="block text-sm font-medium text-gray-700"
                                >Nhập email của bạn</label
                            >
                            <input
                                id="email"
                                type="email"
                                v-model="loginForm.email"
                                :class="{
                                    'border-red-500': v$.loginForm.email.$error,
                                }"
                                required
                                autofocus
                                autocomplete="username"
                                class="block w-full p-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                            />
                            <span
                                v-if="v$.loginForm.email.$error"
                                class="text-xs text-red-500"
                                >Email không hợp lệ</span
                            >
                        </div>
                        <div class="mb-4 form-group">
                            <label
                                for="password"
                                class="block text-sm font-medium text-gray-700"
                                >Nhập password của bạn</label
                            >
                            <input
                                id="password"
                                type="password"
                                v-model="loginForm.password"
                                :class="{
                                    'border-red-500':
                                        v$.loginForm.password.$error,
                                }"
                                required
                                autocomplete="current-password"
                                class="block w-full p-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                            />
                            <span
                                v-if="v$.loginForm.password.$error"
                                class="text-xs text-red-500"
                                >Mật khẩu không được để trống</span
                            >
                        </div>
                        <div
                            class="flex items-center justify-between mb-4 form-options"
                        >
                            <label class="flex items-center">
                                <input
                                    id="remember_me"
                                    v-model="loginForm.remember"
                                    type="checkbox"
                                    name="remember"
                                    class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500"
                                />
                                <span class="ml-2 text-sm text-gray-700"
                                    >Ghi nhớ mật khẩu</span
                                >
                            </label>
                            <a
                                href="#"
                                class="text-sm text-gray-600 underline rounded-md hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                            >
                                Quên mật khẩu?
                            </a>
                        </div>
                        <button
                            type="submit"
                            class="relative z-[1] w-full inline-block px-[23px] py-[10px] text-sm font-bold uppercase tracking-wider text-white bg-[#a05c3c] border-none rounded-none overflow-hidden text-center group cursor-pointer"
                        >
                            Đăng nhập
                            <span
                                class="absolute bottom-0 left-0 w-1/2 h-0 bg-[#131e35] z-[-1] transition-all duration-400 ease-[cubic-bezier(0.77,0,0.18,1)] group-hover:h-full group-focus:h-full"
                            ></span>
                            <span
                                class="absolute top-0 right-0 w-1/2 h-0 bg-[#131e35] z-[-1] transition-all duration-400 ease-[cubic-bezier(0.77,0,0.18,1)] group-hover:h-full group-focus:h-full"
                            ></span>
                        </button>
                        <p
                            class="mt-4 text-sm text-center text-gray-600 register-link"
                        >
                            Nếu bạn chưa có tài khoản?
                            <a
                                href="#"
                                @click.prevent="switchTab('register')"
                                class="text-amber-700 hover:underline"
                                >Đăng ký tại đây.</a
                            >
                        </p>
                    </form>
                    <p v-if="error" class="mt-2 text-center text-red-500">
                        {{ error }}
                    </p>
                </div>

                <!-- Register Form -->
                <div v-if="activeTab === 'register'">
                    <h2 class="mb-4 text-2xl font-bold text-center">Đăng ký</h2>
                    <form @submit.prevent="register" @keydown.enter="register">
                        <div class="mb-4 form-group">
                            <label
                                for="reg-name"
                                class="block text-sm font-medium text-gray-700"
                                >Nhập tên của bạn</label
                            >
                            <input
                                id="reg-name"
                                type="text"
                                v-model="registerForm.name"
                                :class="{
                                    'border-red-500':
                                        v$.registerForm.name.$error,
                                }"
                                required
                                autofocus
                                autocomplete="name"
                                class="block w-full p-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                            />
                            <span
                                v-if="v$.registerForm.name.$error"
                                class="text-xs text-red-500"
                                >Tên không hợp lệ</span
                            >
                        </div>
                        <div class="mb-4 form-group">
                            <label
                                for="reg-name"
                                class="block text-sm font-medium text-gray-700"
                                >Nhập tên của bạn (Username)</label
                            >
                            <input
                                id="reg-name"
                                type="text"
                                v-model="registerForm.name"
                                :class="{
                                    'border-red-500':
                                        v$.registerForm.name.$error,
                                }"
                                required
                                autofocus
                                autocomplete="username"
                                class="block w-full p-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                            />
                            <span
                                v-if="v$.registerForm.name.$error"
                                class="text-xs text-red-500"
                                >Tên không hợp lệ</span
                            >
                            <input
                                type="text"
                                name="username"
                                hidden
                                value=""
                                aria-hidden="true"
                            />
                        </div>
                        <div class="mb-4 form-group">
                            <label
                                for="reg-fullname"
                                class="block text-sm font-medium text-gray-700"
                                >Nhập họ tên của bạn</label
                            >
                            <input
                                id="reg-fullname"
                                type="text"
                                v-model="registerForm.full_name"
                                :class="{
                                    'border-red-500':
                                        v$.registerForm.full_name.$error,
                                }"
                                required
                                autofocus
                                autocomplete="fullname"
                                class="block w-full p-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                            />
                            <span
                                v-if="v$.registerForm.full_name.$error"
                                class="text-xs text-red-500"
                                >Họ tên không hợp lệ</span
                            >
                        </div>
                        <div class="mb-4 form-group">
                            <label
                                for="reg-email"
                                class="block text-sm font-medium text-gray-700"
                                >Nhập email của bạn</label
                            >
                            <input
                                id="reg-email"
                                type="email"
                                v-model="registerForm.email"
                                :class="{
                                    'border-red-500':
                                        v$.registerForm.email.$error,
                                }"
                                required
                                autofocus
                                autocomplete="email"
                                class="block w-full p-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                            />
                            <span
                                v-if="v$.registerForm.email.$error"
                                class="text-xs text-red-500"
                                >Email không hợp lệ</span
                            >
                        </div>
                        <div class="mb-4 form-group">
                            <label
                                for="reg-password"
                                class="block text-sm font-medium text-gray-700"
                                >Nhập password của bạn</label
                            >
                            <input
                                id="reg-password"
                                type="password"
                                v-model="registerForm.password"
                                :class="{
                                    'border-red-500':
                                        v$.registerForm.password.$error,
                                }"
                                required
                                autocomplete="new-password"
                                class="block w-full p-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                            />
                            <span
                                v-if="v$.registerForm.password.$error"
                                class="text-xs text-red-500"
                                >Mật khẩu phải có ít nhất 8 ký tự</span
                            >
                        </div>
                        <div class="mb-4 form-group">
                            <label
                                for="reg-confirm-password"
                                class="block text-sm font-medium text-gray-700"
                                >Xác nhận password</label
                            >
                            <input
                                id="reg-confirm-password"
                                type="password"
                                v-model="registerForm.confirm_password"
                                :class="{
                                    'border-red-500':
                                        v$.registerForm.confirm_password.$error,
                                }"
                                required
                                autocomplete="new-password"
                                class="block w-full p-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                            />
                            <span
                                v-if="v$.registerForm.confirm_password.$error"
                                class="text-xs text-red-500"
                                >Mật khẩu không khớp</span
                            >
                        </div>
                        <div class="mb-4 form-group">
                            <label
                                for="reg-address"
                                class="block text-sm font-medium text-gray-700"
                                >Địa chỉ</label
                            >
                            <input
                                id="reg-address"
                                type="text"
                                v-model="registerForm.address"
                                class="block w-full p-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                            />
                        </div>
                        <div class="mb-4 form-group">
                            <label
                                for="reg-phone"
                                class="block text-sm font-medium text-gray-700"
                                >Số điện thoại</label
                            >
                            <input
                                id="reg-phone"
                                type="text"
                                v-model="registerForm.phone"
                                class="block w-full p-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                            />
                        </div>
                        <div class="mb-4 form-group">
                            <label
                                for="reg-country"
                                class="block text-sm font-medium text-gray-700"
                                >Quốc gia</label
                            >
                            <input
                                id="reg-country"
                                type="text"
                                v-model="registerForm.country"
                                class="block w-full p-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                            />
                        </div>
                        <div class="mb-4 form-group">
                            <label
                                for="reg-company"
                                class="block text-sm font-medium text-gray-700"
                                >Tên công ty</label
                            >
                            <input
                                id="reg-company"
                                type="text"
                                v-model="registerForm.company_name"
                                class="block w-full p-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                            />
                        </div>
                        <button
                            type="submit"
                            class="relative z-[1] w-full inline-block px-[23px] py-[10px] text-sm font-bold uppercase tracking-wider text-white bg-[#a05c3c] border-none rounded-none overflow-hidden text-center group cursor-pointer"
                        >
                            Đăng ký
                            <span
                                class="absolute bottom-0 left-0 w-1/2 h-0 bg-[#131e35] z-[-1] transition-all duration-400 ease-[cubic-bezier(0.77,0,0.18,1)] group-hover:h-full group-focus:h-full"
                            ></span>
                            <span
                                class="absolute top-0 right-0 w-1/2 h-0 bg-[#131e35] z-[-1] transition-all duration-400 ease-[cubic-bezier(0.77,0,0.18,1)] group-hover:h-full group-focus:h-full"
                            ></span>
                        </button>
                        <p
                            class="mt-4 text-sm text-center text-gray-600 register-link"
                        >
                            Nếu bạn đã có tài khoản?
                            <a
                                href="#"
                                @click.prevent="switchTab('login')"
                                class="text-amber-700 hover:underline"
                                >Đăng nhập tại đây.</a
                            >
                        </p>
                    </form>
                    <p v-if="error" class="mt-2 text-center text-red-500">
                        {{ error }}
                    </p>
                </div>
            </div>
        </div>
    </div>
    <Footer />
</template>

<script setup>
import Header from "/components/Header.vue";
import Footer from "/components/Footer.vue";
import Breadcumb from "/components/Breadcumb.vue";
import { ref, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import api from "../../services/api";
import useVuelidate from "@vuelidate/core";
import { required, email, minLength, sameAs } from "@vuelidate/validators";

const route = useRoute();
const router = useRouter();

const activeTab = ref(route.query.tab === "register" ? "register" : "login");
const loginForm = ref({
    email: "",
    password: "",
    remember: false,
});
const registerForm = ref({
    name: "",
    full_name: "",
    email: "",
    password: "",
    confirm_password: "",
    address: "",
    phone: "",
    country: "",
    company_name: "",
});
const error = ref("");

const rules = {
    loginForm: { email: { required, email }, password: { required } },
    registerForm: {
        name: { required, minLength: minLength(3) },
        full_name: { required },
        email: { required, email },
        password: { required, minLength: minLength(8) },
        confirm_password: {
            required,
            sameAs: sameAs(() => registerForm.value.password),
        },
    },
};

const v$ = useVuelidate(rules, { loginForm, registerForm });

watch(activeTab, (newTab) => {
    if (newTab === "login") document.title = "Đăng nhập";
    else if (newTab === "register") document.title = "Đăng ký";
});

const switchTab = (tab) => {
    activeTab.value = tab;
    window.history.pushState({}, "", `/login?tab=${tab}`);
};

const login = async () => {
    const isValid = await v$.value.loginForm.$validate();
    if (!isValid) return;
    try {
        const response = await api.post("/login", {
            email: loginForm.value.email,
            password: loginForm.value.password,
        });
        if (response.data.status === "success") {
            localStorage.setItem("token", response.data.token);
            await fetchUserProfile();
            router.push("/");
        }
    } catch (err) {
        error.value = err.response?.data?.message || "Đăng nhập thất bại";
    }
};

const register = async () => {
    const isValid = await v$.value.registerForm.$validate();
    if (!isValid) return;
    console.log("Sending register data:", registerForm.value);
    try {
        const response = await api.post("/register", {
            name: registerForm.value.name,
            full_name: registerForm.value.full_name,
            email: registerForm.value.email,
            password: registerForm.value.password,
            address: registerForm.value.address,
            phone: registerForm.value.phone,
            country: registerForm.value.country,
            company_name: registerForm.value.company_name,
        });
        console.log("Register response:", response.data);
        if (response.data.status === "success") {
            alert("Đăng ký thành công! Vui lòng đăng nhập.");
            switchTab("login");
        }
    } catch (err) {
        error.value = err.response?.data?.message || "Đăng ký thất bại";
        console.error("Register error:", err);
    }
};

const fetchUserProfile = async () => {
    try {
        const response = await api.get("/profile");
        if (response.data.status === "success") {
            router.push("/");
        }
    } catch (err) {
        error.value = err.response?.data?.message || "Phiên làm việc hết hạn";
        localStorage.removeItem("token");
        router.push("/login");
    }
};

const logout = async () => {
    try {
        await api.post("/logout");
        localStorage.removeItem("token");
        router.push("/login");
    } catch (err) {
        error.value = "Lỗi khi đăng xuất";
    }
};
</script>
