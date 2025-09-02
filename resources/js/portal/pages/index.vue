<template>

    <section class="w-full bg-gray-100 mb-3">
        <div class="max-w-[1600px] mx-auto w-full px-10 min-h-[70px] max-h-[70px] flex justify-between items-center">
            <!-- Topic Title -->
            <a href="javascript:void(0)" class="decoration-0 text-black text-xl font-medium">
                Crud
            </a>
        </div>
    </section>

    <!-- header -->
    <section class="w-full bg-white mb-3">
        <div class="max-w-[1600px] mx-auto w-full px-10">
            <div class="flex justify-between items-center gap-3">

                <!-- Search -->
                <input type="text" name="search" v-model="params.search" @input="searchData()" class="min-w-[350px] max-w-[350px] min-h-[45px] max-h-[45px] placeholder-black rounded-md outline-0 bg-white shadow-[inset_0px_0px_6px_0px_#888] px-5 text-sm" placeholder="Search Here" />
                
                <!-- Add New Data -->
                <button type="button" class="min-h-[45px] max-h-[45px] inline-flex justify-center items-center min-w-[105px] max-w-[105px] font-medium rounded-md outline-0 bg-black text-white cursor-pointer shadow-lg" @click="openManageModal(null)">
                    New
                </button>

            </div>
        </div>
    </section>

    <!-- body -->
    <section class="w-full bg-white">
        <div class="max-w-[1600px] mx-auto w-full px-10">

            <template v-if="!listLoading && listData.length === 0">

                <!-- Empty Screen -->
                <div class="w-full min-h-[650px] max-h-[650px] flex justify-center items-center bg-gray-100 rounded-xl">
                    <div class="flex justify-center items-center flex-col">
                        <div class="mb-5">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-12 h-12">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25m18 0A2.25 2.25 0 0 0 18.75 3H5.25A2.25 2.25 0 0 0 3 5.25m18 0V12a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 12V5.25" />
                            </svg>
                        </div>
                        <div class="mb-2 font-semibold"> No Data Found </div>
                        <div class="font-medium"> Click "Add" for new data </div>
                    </div>
                </div>

            </template>

            <template v-if="listLoading">

                <!-- loading -->
                <div class="w-full min-h-[650px] max-h-[650px] flex justify-center items-center bg-gray-100 rounded-xl">
                    <div class="w-12 h-12 rounded-full border-6 border-t-transparent border-gray-700 animate-spin"></div>
                </div>
            </template>

            <template v-if="!listLoading && listData.length !== 0">

                <!-- list data -->
                <div class="w-full min-h-[650px] max-h-[650px] overflow-y-auto p-2">
                    <table class="table-auto w-full">
                        <thead class="w-full">
                            <tr class="w-full bg-gray-200">
                                <th class="min-w-[190px] max-w-[190px] font-semibold text-start px-5 py-2 text-sm">
                                    Name
                                </th>
                                <th class="min-w-[250px] max-w-[250px] font-semibold text-start px-5 py-2 text-sm">
                                    Email
                                </th>
                                <th class="min-w-[190px] max-w-[190px] font-semibold text-start px-5 py-2 text-sm">
                                    Phone Number
                                </th>
                                <th class="min-w-[500px] max-w-[500px] font-semibold text-start px-5 py-2 text-sm">
                                    Address
                                </th>
                                <th class="min-w-[90px] max-w-[90px] font-semibold text-end px-5 py-2 text-sm">
                                    Action
                                </th>
                            </tr>
                        </thead>
                        <tbody class="w-full">
                            <tr class="w-full bg-white duration-500 hover:bg-gray-100" v-for="(each, index) in listData" :key="index">
                                <td class="min-w-[190px] max-w-[190px] font-medium text-start px-5 py-2 text-xs text-gray-700">
                                    <div class="flex justify-start items-center gap-3">
                                        <div class="bg-gray-600 text-white rounded-full min-w-[50px] max-w-[50px] min-h-[50px] max-h-[50px] inline-flex justify-center items-center">
                                            {{ shortName(each.name) }}
                                        </div>
                                        <div class="truncate">
                                            {{ each.name }}
                                        </div>
                                    </div>
                                </td>
                                <td class="min-w-[250px] max-w-[250px] font-medium text-start px-5 py-2 text-xs text-gray-700">
                                    <div class="truncate">
                                        {{ each.email }}
                                    </div>
                                </td>
                                <td class="min-w-[190px] max-w-[190px] font-medium text-start px-5 py-2 text-xs text-gray-700">
                                    <div class="truncate">
                                        {{ each.phone_number }}
                                    </div>
                                </td>
                                <td class="min-w-[500px] max-w-[500px] font-medium text-start px-5 py-2 text-xs text-gray-700">
                                    <div class="truncate">
                                        {{ each.address }}
                                    </div>
                                </td>
                                <td class="min-w-[90px] max-w-[90px] font-medium text-start px-5 py-2">
                                    <div class="flex items-center justify-end gap-3">
                                        <button type="button" class="outline-0 bg-gray-200 cursor-pointer min-w-[35px] max-w-[35px] min-h-[35px] max-h-[35px] inline-flex justify-center items-center rounded-full" @click="openManageModal(each.id)">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
                                            </svg>
                                        </button>
                                        <button type="button" class="outline-0 bg-gray-200 cursor-pointer min-w-[35px] max-w-[35px] min-h-[35px] max-h-[35px] inline-flex justify-center items-center rounded-full" @click="openDeleteModal(each.id)">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </template>

            <template v-if="!listLoading && listData.length !== 0">

                <div class="flex justify-between items-center mt-5">

                    <!-- Pagination -->
                    <div class="flex justify-start items-center gap-2">

                        <!-- First Page -->
                        <button type="button" class="cursor-pointer min-w-[35px] max-w-[35px] min-h-[35px] max-h-[35px] rounded-full outline-0 bg-gray-200 hover:bg-gray-500 text-black hover:text-white duration-500 inline-flex justify-center items-center text-sm font-medium disabled:pointer-events-none" :disabled="meta.current_page === 1" @click="changePage(1)">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-3 h-3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m18.75 4.5-7.5 7.5 7.5 7.5m-6-15L5.25 12l7.5 7.5" />
                            </svg>
                        </button>

                        <!-- Previous Page -->
                        <button type="button" class="cursor-pointer min-w-[35px] max-w-[35px] min-h-[35px] max-h-[35px] rounded-full outline-0 bg-gray-200 hover:bg-gray-500 text-black hover:text-white duration-500 inline-flex justify-center items-center text-sm font-medium disabled:pointer-events-none" :disabled="meta.current_page === 1" @click="changePage(meta.current_page - 1)">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-3 h-3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                            </svg>
                        </button>

                        <!-- Page Numbers -->
                        <button v-for="page in getPageNumbers()" :key="page" type="button" class="cursor-pointer min-w-[35px] max-w-[35px] min-h-[35px] max-h-[35px] rounded-full outline-0 duration-500 inline-flex justify-center items-center text-sm font-medium disabled:pointer-events-none" :class="page === meta.current_page ? 'bg-gray-600 text-white' : 'bg-gray-200 text-black hover:bg-gray-500 hover:text-white'" @click="changePage(page)">
                            {{ page }}
                        </button>

                        <!-- Next Page -->
                        <button type="button" class="cursor-pointer min-w-[35px] max-w-[35px] min-h-[35px] max-h-[35px] rounded-full outline-0 bg-gray-200 hover:bg-gray-500 text-black hover:text-white duration-500 inline-flex justify-center items-center text-sm font-medium disabled:pointer-events-none" :disabled="meta.current_page === getTotalPages()" @click="changePage(meta.current_page + 1)">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-3 h-3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </button>

                        <!-- Last Page -->
                        <button type="button" class="cursor-pointer min-w-[35px] max-w-[35px] min-h-[35px] max-h-[35px] rounded-full outline-0 bg-gray-200 hover:bg-gray-500 text-black hover:text-white duration-500 inline-flex justify-center items-center text-sm font-medium disabled:pointer-events-none" :disabled="meta.current_page === getTotalPages()" @click="changePage(getTotalPages())">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-3 h-3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m5.25 4.5 7.5 7.5-7.5 7.5m6-15 7.5 7.5-7.5 7.5" />
                            </svg>
                        </button>

                    </div>

                    <!-- Showing X – Y of Z -->
                    <div class="font-medium text-sm inline-flex justify-end items-center gap-3">
                        <span>{{ meta.display_text }}</span>
                        <div class="relative">
                            <select v-model="params.per_page" @change="changePage(1)"
                                class="min-w-[95px] max-w-[95px] min-h-[45px] max-h-[45px] border border-gray-200 rounded-md bg-white shadow-[inset_0px_0px_6px_0px_#888] px-5 text-sm appearance-none">
                                <option :value="20">20</option>
                                <option :value="40">40</option>
                                <option :value="60">60</option>
                                <option :value="80">80</option>
                                <option :value="100">100</option>
                            </select>
                            <div class="absolute top-0 bottom-0 end-0 flex justify-end items-center pe-4 pointer-events-none">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

            </template>

        </div>
    </section>

    <!-- Manage Modal -->
    <section class="fixed inset-0 grid sm:justify-center items-center duration-500 z-50 p-5 overflow-y-auto" :class="{ 'invisible bg-black/35' : !isActiveManageModal, 'visible bg-black/65' : isActiveManageModal }" @click="closeManageModal()">
        <form @submit.prevent="manageApi()" class="bg-white rounded-3xl w-full sm:max-w-[450px] sm:min-w-[450px] p-8 duration-500 origin-top" :class="{ 'translate-y-0 opacity-100' : isActiveManageModal, '-translate-y-1/2 opacity-0' : !isActiveManageModal }" @click.stop>
            <div class="w-full flex justify-between items-center mb-3">
                <div class="text-xl">
                    <template v-if="formData.id"> Edit </template>
                    <template v-else> Create </template>
                    Crud
                </div>
                <button type="button" class="min-w-[45px] max-w-[45px] min-h-[45px] max-h-[45px] inline-flex justify-center items-center rounded-full outline-0 bg-gray-200 duration-500 text-black hover:text-white hover:bg-gray-600 cursor-pointer" @click="closeManageModal()">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="w-full block">
                <div class="mb-3 w-full block">
                    <label for="name" class="block w-full mb-2 font-medium text-xs"> Name </label>
                    <input id="name" type="text" name="name" v-model="formData.name" class="w-full font-medium text-xs min-h-[45px] max-h-[45px] outline-0 border border-gray-300 focus-within:border-blue-400 ring-0 focus-within:ring-2 duration-500 rounded-lg px-5 ring-transparent focus-within:ring-blue-400/75" autocomplete="off" />
                    <div class="text-red-500 text-xs mt-2 font-medium" v-if="errors?.name"> {{ errors?.name[0] }} </div>
                </div>
                <div class="mb-3 w-full block">
                    <label for="email" class="block w-full mb-2 font-medium text-xs"> Email </label>
                    <input id="email" type="email" name="email" v-model="formData.email" class="w-full font-medium text-xs min-h-[45px] max-h-[45px] outline-0 border border-gray-300 focus-within:border-blue-400 ring-0 focus-within:ring-2 duration-500 rounded-lg px-5 ring-transparent focus-within:ring-blue-400/75" autocomplete="off" />
                    <div class="text-red-500 text-xs mt-2 font-medium" v-if="errors?.email"> {{ errors?.email[0] }} </div>
                </div>
                <div class="mb-3 w-full block">
                    <label for="password" class="block w-full mb-2 font-medium text-xs"> Password </label>
                    <input id="password" type="password" name="password" v-model="formData.password" class="w-full font-medium text-xs min-h-[45px] max-h-[45px] outline-0 border border-gray-300 focus-within:border-blue-400 ring-0 focus-within:ring-2 duration-500 rounded-lg px-5 ring-transparent focus-within:ring-blue-400/75" autocomplete="off" />
                    <div class="text-red-500 text-xs mt-2 font-medium" v-if="errors?.password"> {{ errors?.password[0] }} </div>
                </div>
                <div class="mb-3 w-full block">
                    <label for="password_confirmation" class="block w-full mb-2 font-medium text-xs"> Password Confirmation </label>
                    <input id="password_confirmation" type="password" name="password_confirmation" v-model="formData.password_confirmation" class="w-full font-medium text-xs min-h-[45px] max-h-[45px] outline-0 border border-gray-300 focus-within:border-blue-400 ring-0 focus-within:ring-2 duration-500 rounded-lg px-5 ring-transparent focus-within:ring-blue-400/75" autocomplete="off" />
                    <div class="text-red-500 text-xs mt-2 font-medium" v-if="errors?.password_confirmation"> {{ errors?.password_confirmation[0] }} </div>
                </div>
                <div class="mb-3 w-full block">
                    <label for="phone_number" class="block w-full mb-2 font-medium text-xs"> Phone Number </label>
                    <input id="phone_number" type="text" name="phone_number" v-model="formData.phone_number" class="w-full font-medium text-xs min-h-[45px] max-h-[45px] outline-0 border border-gray-300 focus-within:border-blue-400 ring-0 focus-within:ring-2 duration-500 rounded-lg px-5 ring-transparent focus-within:ring-blue-400/75" autocomplete="off" />
                    <div class="text-red-500 text-xs mt-2 font-medium" v-if="errors?.phone_number"> {{ errors?.phone_number[0] }} </div>
                </div>
                <div class="mb-3 w-full block">
                    <label for="address" class="block w-full mb-2 font-medium text-xs"> Address </label>
                    <input id="address" type="text" name="address" v-model="formData.address" class="w-full font-medium text-xs min-h-[45px] max-h-[45px] outline-0 border border-gray-300 focus-within:border-blue-400 ring-0 focus-within:ring-2 duration-500 rounded-lg px-5 ring-transparent focus-within:ring-blue-400/75" autocomplete="off" />
                    <div class="text-red-500 text-xs mt-2 font-medium" v-if="errors?.address"> {{ errors?.address[0] }} </div>
                </div>
            </div>
            <div class="w-full flex justify-end items-center gap-3">
                <button type="button" class="min-w-[120px] max-w-[120px] min-h-[45px] max-h-[45px] inline-flex justify-center items-center rounded-lg duration-500 bg-gray-200 hover:bg-gray-300 text-xs font-medium cursor-pointer" @click="closeManageModal()">
                    Cancel
                </button>
                <button type="submit" class="min-w-[120px] max-w-[120px] min-h-[45px] max-h-[45px] inline-flex justify-center items-center rounded-lg duration-500 bg-black/85 text-white hover:bg-black text-xs font-medium cursor-pointer" v-if="!manageLoading">
                    <template v-if="formData.id"> Update </template>
                    <template v-else> Create </template>
                </button>
                <button type="button" class="min-w-[120px] max-w-[120px] min-h-[45px] max-h-[45px] inline-flex justify-center items-center rounded-lg duration-500 bg-black/85 text-white hover:bg-black text-xs font-medium cursor-pointer" v-if="manageLoading">
                    <span class="min-w-4 max-w-4 animate-spin min-h-4 max-h-4 rounded-full border-3 border-t-transparent border-white"></span>
                </button>
            </div>
        </form>
    </section>

    <!-- Delete Modal -->
    <section class="fixed inset-0 grid sm:justify-center items-center duration-500 z-50 p-5 overflow-y-auto" :class="{ 'invisible bg-black/35' : !isActiveDeleteModal, 'visible bg-black/65' : isActiveDeleteModal }" @click="closeDeleteModal()">
        <form @submit.prevent="deleteApi()" class="bg-white rounded-3xl w-full sm:max-w-[450px] sm:min-w-[450px] p-8 duration-500 origin-top" :class="{ 'translate-y-0 opacity-100' : isActiveDeleteModal, '-translate-y-1/2 opacity-0' : !isActiveDeleteModal }" @click.stop>
            <div class="w-full flex justify-center items-center flex-col">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-16 h-16 text-red-500">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                </svg>
                <div class="mt-3 text-xl"> Are You Sure? </div>
            </div>
            <div class="w-full flex justify-center items-center gap-3 mt-5">
                <button type="button" class="min-w-[120px] max-w-[120px] min-h-[45px] max-h-[45px] inline-flex justify-center items-center rounded-lg duration-500 bg-gray-200 hover:bg-gray-300 text-sm font-medium cursor-pointer" @click="closeDeleteModal()">
                    Cancel
                </button>
                <button type="submit" class="min-w-[120px] max-w-[120px] min-h-[45px] max-h-[45px] inline-flex justify-center items-center rounded-lg duration-500 bg-red-500/85 text-white hover:bg-red-500 text-sm font-medium cursor-pointer" v-if="!deleteLoading">
                    Confirm
                </button>
                <button type="button" class="min-w-[120px] max-w-[120px] min-h-[45px] max-h-[45px] inline-flex justify-center items-center rounded-lg duration-500 bg-red-500/85 text-white hover:bg-red-500 text-sm font-medium cursor-pointer" v-if="deleteLoading">
                    <span class="min-w-4 max-w-4 animate-spin min-h-4 max-h-4 rounded-full border-3 border-t-transparent border-white"></span>
                </button>
            </div>
        </form>
    </section>

</template>

<script>
import axios from 'axios';
import apiRoutes from '../../apiController/apiRoutes';
import apiServices from '../../apiController/apiServices';

export default {
    data() {
        return {
            isActiveManageModal: false,
            isActiveDeleteModal: false,
            formData: {
                id: null,
                name: '',
                email: '',
                password: '',
                password_confirmation: '',
                phone_number: '',
                address: '',
            },
            manageLoading: false,
            deleteLoading: false,
            singleLoading: false,
            listLoading: false,
            listData: [],
            meta: {},
            params: {
                search: null,
                page: 1,
                per_page: 20,
            },
            pageStart: 1,
            pageShowMax: 3,
            searchTimeout: null,
            errors: {},
        }
    },
    mounted() {
        this.listApi();
    },
    methods: {

        // open manage modal
        openManageModal(id = null) {
            this.errors = {};
            if(id) {
                this.formData.id = id;
                this.singleApi(id);
            } else {
                this.formData = {};
            }
            this.isActiveManageModal = true;
        },

        // close manage modal
        closeManageModal() {
            this.isActiveManageModal = false;
        },

        // open manage modal
        openDeleteModal(id = null) {
            this.errors = {};
            this.formData.id = id;
            this.isActiveDeleteModal = true;
        },

        // close manage modal
        closeDeleteModal() {
            this.isActiveDeleteModal = false;
        },

        // manage api
        manageApi() {
            if (this.formData.id) {
                this.updateApi();
            } else {
                this.createApi();
            }
        },

        // create api
        async createApi() {
            try {
                this.errors = {};
                this.manageLoading = true;

                let formData = new FormData();
                formData.append("name", this.formData.name);
                formData.append("email", this.formData.email);
                formData.append("phone_number", this.formData.phone_number || '');
                formData.append("address", this.formData.address || '');
                formData.append("password", this.formData.password);
                formData.append("password_confirmation", this.formData.password_confirmation);
                await axios.post(apiRoutes.users, formData, { headers: apiServices.mediaHeaderContent });
                this.closeManageModal();
                await this.listApi();
            } catch (e) {
                this.errors = e.response?.data?.errors || {};
            } finally {
                this.manageLoading = false;
            }
        },

        // update api
        async updateApi() {
            try {
                this.errors = {};
                this.manageLoading = true;
                let formData = new FormData();
                formData.append("name", this.formData.name);
                formData.append("email", this.formData.email);
                formData.append("phone_number", this.formData.phone_number);
                formData.append("address", this.formData.address);
                formData.append("password", this.formData.password);
                formData.append("password_confirmation", this.formData.password_confirmation);
                await axios.post(`${apiRoutes.users}/${this.formData.id}`, formData, { headers: apiServices.mediaHeaderContent, params: { _method: 'PUT' } });
                this.closeManageModal();
                await this.listApi();
            } catch (e) {
                this.errors = e.response?.data?.errors || {};
            } finally {
                this.manageLoading = false;
            }
        },

        // delete api
        async deleteApi() {
            try {
                this.deleteLoading = true;
                await axios.delete(`${apiRoutes.users}/${this.formData.id}`, { headers: apiServices.mediaHeaderContent });
                await this.listApi();
                this.closeDeleteModal();
            } catch (e) {
                console.error("Delete error:", e);
            } finally {
                this.deleteLoading = false;
            }
        },

        // single api
        async singleApi(id) {
            try {
                this.singleLoading = true;
                const response = await axios.get(`${apiRoutes.users}/${id}`, { headers: apiServices.mediaHeaderContent });
                this.formData = response.data.data;
            } catch (e) {
                console.error("Delete error:", e);
            } finally {
                this.singleLoading = false;
            }
        },

        // list api integration
        async listApi() {
            try {
                this.listLoading = true;
                const response = await axios.get(apiRoutes.users, { params: this.params, headers: apiServices.mediaHeaderContent });
                this.listData = response.data.items;
                this.meta = response.data.pagination;
                this.adjustPageStart();
            } catch (e) {
                console.error("List error:", e);
            } finally {
                this.listLoading = false;
            }
        },

        // search data
        searchData() {
            if (this.searchTimeout) clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => {
                this.params.page = 1;
                this.pageStart = 1;
                this.listApi();
            }, 500);
        },

        // get total pages
        getTotalPages() {
            if (!this.meta.total || !this.meta.per_page) return 1;
            return Math.ceil(this.meta.total / this.meta.per_page);
        },

        // get page numbers
        getPageNumbers() {
            const total = this.getTotalPages();
            const pages = [];
            let start = this.pageStart;
            let end = Math.min(start + this.pageShowMax - 1, total);
            for (let i = start; i <= end; i++) {
                pages.push(i);
            }
            return pages;
        },

        // change page
        async changePage(page) {
            const total = this.getTotalPages();
            if (page < 1 || page > total) return;
            this.params.page = page;
            await this.listApi();
        },

        // adjust pageStart dynamically
        adjustPageStart() {
            const total = this.getTotalPages();
            const current = this.meta.current_page;

            if (current < this.pageStart) {
                this.pageStart = current;
            } else if (current >= this.pageStart + this.pageShowMax) {
                this.pageStart = current - this.pageShowMax + 1;
            }

            // prevent overflow
            if (this.pageStart + this.pageShowMax - 1 > total) {
                this.pageStart = Math.max(1, total - this.pageShowMax + 1);
            }
        },

        // next page
        async nextPage() {
            if (this.meta.current_page < this.getTotalPages()) {
                this.params.page = this.meta.current_page + 1;
                await this.listApi();
            }
        },

        // previous page
        async prevPage() {
            if (this.meta.current_page > 1) {
                this.params.page = this.meta.current_page - 1;
                await this.listApi();
            }
        },

        // change per page
        async changePerPage(perPage) {
            this.params.per_page = perPage;
            this.params.page = 1;
            this.pageStart = 1;
            await this.listApi();
        },

        // short name
        shortName(fullName) {
            const parts = fullName.trim().split(" ");
            return (parts[0][0] + parts[1][0]).toUpperCase();
        },

    }
}
</script>
