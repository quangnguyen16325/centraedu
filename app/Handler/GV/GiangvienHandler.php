<?php

namespace App\Handler\GV;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Entity\Giangvien;
use App\Entity\Donvi;
use App\Mail\InviteActivationMail;

class GiangvienHandler
{
    /**
     * Switch academic year/semester in session and DB.
     */
    public function switchSemester($namhoc, $hocky, $email)
    {
        session()->put('namhoc', $namhoc);
        session()->put('hocky', $hocky);

        $select = DB::select('SELECT id FROM table_namhoc_hocky_hienhanh  WHERE email = ? ', [$email]);

        if (0 == count($select)) {
            DB::update('insert into table_namhoc_hocky_hienhanh(namhoc,hocky, email) VALUES(?, ?, ?)', [$namhoc, $hocky, $email]);
        } else {
            DB::update('update table_namhoc_hocky_hienhanh SET hocky = ?, namhoc = ? WHERE email=?', [$hocky, $namhoc, $email]);
        }
    }

    /**
     * Get list of all teachers with department info.
     */
    public function getTeacherList()
    {
        return DB::table('table_giangvien')
            ->join('table_donvi', 'table_donvi.id', '=', 'table_giangvien.donvi_id')
            ->where('is_gv', 1)->orderBy('ten')
            ->select('table_giangvien.id', 'hodem', 'ten', 'phone', 'chucdanh', 'table_giangvien.email', 'username', 'tendonvi')
            ->get();
    }

    /**
     * Get all departments.
     */
    public function getDepartments()
    {
        return Donvi::query()->select('*')->get()->toArray();
    }

    /**
     * Store a new teacher.
     */
    public function storeTeacher($data)
    {
        $gv = new Giangvien();
        $gv->hodem = $data['hodem'];
        $gv->ten = $data['ten'];
        $gv->username = $data['username'];
        $gv->phone = $data['phone'];
        $gv->chucdanh = $data['chucdanh'];
        $gv->email = $data['email'];
        $gv->donvi_id = $data['donvi'];
        $gv->is_gv = '1';
        $gv->save();

        // Auto-send activation invite
        if (!empty($data['email'])) {
            $this->sendGvActivationInvite(
                $data['email'],
                trim(($data['hodem'] ?? '') . ' ' . ($data['ten'] ?? ''))
            );
        }
    }

    /**
     * Send activation invite email to a newly created teacher.
     */
    public function sendGvActivationInvite(string $email, string $teacherName): bool
    {
        try {
            $token = Str::random(64);
            $adminEmail = session()->get('emailadmin', 'system');

            // Upsert invitation
            $existing = DB::table('table_invitations')
                ->where('email', $email)
                ->where('status', 'pending')
                ->first();

            if ($existing) {
                DB::table('table_invitations')
                    ->where('id', $existing->id)
                    ->update([
                        'token'      => $token,
                        'invited_by' => $adminEmail,
                        'expires_at' => now()->addDays(7),
                        'updated_at' => now(),
                    ]);
            } else {
                DB::table('table_invitations')->insert([
                    'email'      => $email,
                    'token'      => $token,
                    'role'       => 'giangvien',
                    'invited_by' => $adminEmail,
                    'status'     => 'pending',
                    'expires_at' => now()->addDays(7),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Update GV token
            DB::table('table_giangvien')
                ->where('email', $email)
                ->update(['activation_token' => $token]);

            // Send email
            $activateUrl = url('/gv/auth/activate/' . $token);
            $schoolName = setting('app.school_name', 'Hệ thống Đào tạo');
            Mail::to($email)->send(new InviteActivationMail($activateUrl, $teacherName, $schoolName));

            return true;
        } catch (\Exception $e) {
            Log::error('GV auto invite failed for ' . $email . ': ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get single teacher for editing.
     */
    public function getTeacherById($id)
    {
        return DB::table('table_giangvien')
            ->join('table_donvi', 'table_donvi.id', '=', 'table_giangvien.donvi_id')
            ->where('is_gv', 1)
            ->where('table_giangvien.id', $id)
            ->select('table_giangvien.id', 'hodem', 'ten', 'phone', 'chucdanh', 'table_giangvien.email', 'username', 'tendonvi', 'donvi_id')
            ->first();
    }

    /**
     * Update an existing teacher.
     */
    public function updateTeacher($id, $data)
    {
        $gv = Giangvien::query()->find($id);
        $gv->hodem = $data['hodem'];
        $gv->ten = $data['ten'];
        $gv->username = $data['username'];
        $gv->phone = $data['phone'];
        $gv->chucdanh = $data['chucdanh'];
        $gv->email = $data['email'];
        $gv->donvi_id = $data['donvi'];
        $gv->save();
    }
}
