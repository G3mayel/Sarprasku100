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

  const { data, setData, post, processing, errors, reset, clearErrors } = useForm({
    nisn: "",
    username: "",
    password: "",
  });

  const isSiswa = role === "siswa";
  const identifierLabel = isSiswa ? "NISN" : "Username";
  const identifierValue = isSiswa ? data.nisn : data.username;
  const identifierError = isSiswa ? errors.nisn : errors.username;

  const switchRole = (next) => {
    setRole(next);
    clearErrors();
    setData("password", "");
    if (next === "siswa") setData("username", "");
    if (next === "admin") setData("nisn", "");
  };

  const submit = (e) => {
    e.preventDefault();
    clearErrors();

    post(LOGIN_URL[role], {
      preserveScroll: true,
      transform: () =>
        isSiswa
          ? { nisn: data.nisn, password: data.password }
          : { username: data.username, password: data.password },
      onFinish: () => reset("password"),
    });
  };

  return (
    <div className="relative min-h-screen bg-[radial-gradient(1200px_700px_at_0%_0%,rgba(99,102,241,0.25),transparent_55%),radial-gradient(900px_700px_at_100%_15%,rgba(147,51,234,0.18),transparent_55%),linear-gradient(to_bottom_right,#f8fafc,#eef2ff,#f1f5f9)]">
      <div className="relative min-h-screen bg-gradient-to-br from-slate-50 via-indigo-50 to-slate-100">
        <div className="mx-auto flex min-h-screen max-w-6xl items-center justify-center px-4 py-10 sm:px-6">
        <div className="w-full max-w-[420px]">
          <div className="mb-5 flex items-center justify-between">
            <Link
              href="/"
              className="inline-flex items-center gap-2 rounded-md bg-white/70 px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm backdrop-blur hover:bg-white"
            >
              <ArrowLeft className="h-4 w-4" />
              Home
            </Link>

            <div className="flex items-center gap-2">
              <img src={isSiswa ? logoSiswa : logoAdmin} alt="SarprasKu" className="h-9 w-auto" />
            </div>
          </div>

          <Card className="rounded-2xl border-white/60 bg-white/80 shadow-[0_24px_60px_rgba(15,23,42,0.12)] backdrop-blur">
            <div className="p-7 sm:p-8">
              <div className="mb-5">
                <div className="text-2xl font-extrabold tracking-tight text-slate-900">Masuk</div>
                <div className="mt-1 text-sm text-slate-600">
                  {isSiswa ? "Gunakan NISN untuk akun siswa." : "Gunakan username untuk akun admin."}
                </div>
              </div>

              <div className="mb-6 inline-flex w-full rounded-md bg-slate-100/70 p-1">
                <button
                  type="button"
                  onClick={() => switchRole("siswa")}
                  className={cn(
                    "flex flex-1 items-center justify-center gap-2 rounded-md px-3 py-2 text-sm font-semibold transition",
                    isSiswa
                      ? "bg-white text-slate-900 shadow-sm ring-1 ring-slate-200"
                      : "text-slate-600 hover:text-slate-900"
                  )}
                >
                  <User className="h-4 w-4" />
                  Siswa
                </button>

                <button
                  type="button"
                  onClick={() => switchRole("admin")}
                  className={cn(
                    "flex flex-1 items-center justify-center gap-2 rounded-md px-3 py-2 text-sm font-semibold transition",
                    !isSiswa
                      ? "bg-white text-slate-900 shadow-sm ring-1 ring-slate-200"
                      : "text-slate-600 hover:text-slate-900"
                  )}
                >
                  <ShieldCheck className="h-4 w-4" />
                  Admin
                </button>
              </div>

              <form onSubmit={submit} className="space-y-4">
                <div className="space-y-2">
                  <Label className="text-xs font-semibold tracking-wide text-slate-900">
                    {identifierLabel}
                  </Label>
                  <Input
                    value={identifierValue}
                    onChange={(e) =>
                      isSiswa ? setData("nisn", e.target.value) : setData("username", e.target.value)
                    }
                    placeholder={isSiswa ? "Masukkan NISN" : "Masukkan username"}
                    inputMode={isSiswa ? "numeric" : undefined}
                    autoCapitalize="none"
                    disabled={processing}
                    className={cn(
                      "h-11 rounded-md border-slate-200 bg-white",
                      identifierError && "border-red-400 focus-visible:ring-red-200"
                    )}
                  />
                  {identifierError && (
                    <p className="text-xs font-medium text-red-600">{identifierError}</p>
                  )}
                </div>

                <div className="space-y-2">
                  <Label className="text-xs font-semibold tracking-wide text-slate-900">
                    Password
                  </Label>
                  <Input
                    type="password"
                    value={data.password}
                    onChange={(e) => setData("password", e.target.value)}
                    placeholder="Masukkan password"
                    disabled={processing}
                    className={cn(
                      "h-11 rounded-md border-slate-200 bg-white",
                      errors.password && "border-red-400 focus-visible:ring-red-200"
                    )}
                  />
                  {errors.password && (
                    <p className="text-xs font-medium text-red-600">{errors.password}</p>
                  )}
                </div>

                <Button
                  type="submit"
                  disabled={processing}
                  className="h-11 w-full rounded-md bg-blue-700 font-semibold hover:bg-blue-800"
                >
                  {processing ? "Memproses..." : "Masuk"}
                </Button>

                <div className="pt-1 text-center text-xs text-slate-500">
                  Lupa akses? Hubungi Admin Sarpras.
                </div>
              </form>
            </div>
          </Card>

          <div className="mt-4 text-center text-xs text-slate-500">
            © SarprasKu • 2026
          </div>
        </div>
        </div>
      </div>
    </div>
  );
}

