import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, useForm, Link } from '@inertiajs/react';

export default function Create({ auth, users, departments }) {
    const { data, setData, post, processing, errors } = useForm({
        user_id: '',
        employee_code: '',
        full_name: '',
        department_id: '',
        position: '',
        basic_salary: '',
        status: 'Active',
        hire_date: '',
    });

    const submit = (e) => {
        e.preventDefault();
        post(route('employees.store'));
    };

    return (
        <AuthenticatedLayout user={auth.user} header={<h2 className="text-xl font-semibold">Tambah Karyawan</h2>}>
            <Head title="Tambah Karyawan" />
            <div className="py-12">
                <div className="max-w-3xl mx-auto bg-white p-8 shadow rounded-lg">
                    <form onSubmit={submit} className="space-y-4">
                        {/* Pilih User Account */}
                        <div>
                            <label className="block text-sm font-medium">Akun User</label>
                            <select className="w-full border-gray-300 rounded-md" 
                                value={data.user_id} onChange={e => setData('user_id', e.target.value)}>
                                <option value="">Pilih Akun</option>
                                {users.map(user => <option key={user.id} value={user.id}>{user.email}</option>)}
                            </select>
                            {errors.user_id && <div className="text-red-500 text-xs">{errors.user_id}</div>}
                        </div>

                        {/* Nama Lengkap & NIP */}
                        <div className="grid grid-cols-2 gap-4">
                            <div>
                                <label className="block text-sm font-medium">NIP (Kode Karyawan)</label>
                                <input type="text" className="w-full border-gray-300 rounded-md" 
                                    value={data.employee_code} onChange={e => setData('employee_code', e.target.value)} />
                                {errors.employee_code && <div className="text-red-500 text-xs">{errors.employee_code}</div>}
                            </div>
                            <div>
                                <label className="block text-sm font-medium">Nama Lengkap</label>
                                <input type="text" className="w-full border-gray-300 rounded-md" 
                                    value={data.full_name} onChange={e => setData('full_name', e.target.value)} />
                            </div>
                        </div>

                        {/* Gaji & Jabatan */}
                        <div className="grid grid-cols-2 gap-4">
                            <div>
                                <label className="block text-sm font-medium">Jabatan</label>
                                <input type="text" className="w-full border-gray-300 rounded-md" 
                                    value={data.position} onChange={e => setData('position', e.target.value)} />
                            </div>
                            <div>
                                <label className="block text-sm font-medium">Gaji Pokok</label>
                                <input type="number" className="w-full border-gray-300 rounded-md" 
                                    value={data.basic_salary} onChange={e => setData('basic_salary', e.target.value)} />
                            </div>
                        </div>

                        <button type="submit" disabled={processing} className="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                            Simpan Karyawan
                        </button>
                    </form>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}