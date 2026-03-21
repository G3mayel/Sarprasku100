import React from "react";
import { Link, useForm } from "@inertiajs/react";
import { ShieldCheck, User, ArrowLeft } from "lucide-react";
import { Card } from "@/Components/ui/card";
import { Button } from "@/Components/ui/button";
import { Input } from "@/Components/ui/input";
import { Label } from "@/Components/ui/label";
import { cn } from "@/lib/utils";

const logoSiswa = "/img/logo-siswa.svg";
const logoAdmin = "/img/logo-admin.svg";

const LOGIN_URL = {
    siswa: "/login",
    admin: "/admin/login",
};

export default function Login({ role: initialRole = "siswa" }) {
    const [role, setRole] = React.useState(initialRole);

    const {
        data,
        setData,
        post,
        processing,
        errors,
        reset,
        clearErrors,
    } = useForm({
        identifier: "",
        password: "",
    });

    const isSiswa = role === "siswa";

    const switchRole = (next) => {
        setRole(next);
        clearErrors();
        reset("identifier", "password");
    };

    const submit = (e) => {
        e.preventDefault();

        post(LOGIN_URL[role], {
            preserveScroll: true,
            onFinish: () => reset("password"),
        });
    };

    return (
        <div className="min-h-screen flex items-center justify-center bg-slate-100">
            <div className="w-full max-w-md">
                <div className="mb-4 flex justify-between items-center">
                    <Link href="/" className="text-sm flex items-center gap-2">
                        <ArrowLeft className="w-4 h-4" />
                        Home
                    </Link>

                    <img
                        src={isSiswa ? logoSiswa : logoAdmin}
                        className="h-8"
                    />
                </div>

                <Card className="p-6 space-y-4">
                    <h1 className="text-xl font-bold">Login</h1>

                    {/* SWITCH ROLE */}
                    <div className="flex gap-2">
                        <button
                            type="button"
                            onClick={() => switchRole("siswa")}
                            className={cn(
                                "flex-1 p-2 rounded",
                                isSiswa ? "bg-white shadow" : "bg-gray-100"
                            )}
                        >
                            <User className="inline w-4 h-4 mr-1" />
                            Siswa
                        </button>

                        <button
                            type="button"
                            onClick={() => switchRole("admin")}
                            className={cn(
                                "flex-1 p-2 rounded",
                                !isSiswa ? "bg-white shadow" : "bg-gray-100"
                            )}
                        >
                            <ShieldCheck className="inline w-4 h-4 mr-1" />
                            Admin
                        </button>
                    </div>

                    {/* FORM */}
                    <form onSubmit={submit} className="space-y-3">
                        <div>
                            <Label>
                                {isSiswa ? "NISN" : "Username"}
                            </Label>
                            <Input
                                value={data.identifier}
                                onChange={(e) =>
                                    setData("identifier", e.target.value)
                                }
                                placeholder={
                                    isSiswa
                                        ? "Masukkan NISN"
                                        : "Masukkan Username"
                                }
                            />
                            {errors.identifier && (
                                <div className="text-red-500 text-xs">
                                    {errors.identifier}
                                </div>
                            )}
                        </div>

                        <div>
                            <Label>Password</Label>
                            <Input
                                type="password"
                                value={data.password}
                                onChange={(e) =>
                                    setData("password", e.target.value)
                                }
                            />
                            {errors.password && (
                                <div className="text-red-500 text-xs">
                                    {errors.password}
                                </div>
                            )}
                        </div>

                        <Button
                            type="submit"
                            disabled={processing}
                            className="w-full"
                        >
                            {processing ? "Loading..." : "Login"}
                        </Button>
                    </form>
                </Card>
            </div>
        </div>
    );
}