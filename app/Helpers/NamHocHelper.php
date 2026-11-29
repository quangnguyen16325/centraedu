<?php

namespace App\Helpers;

use App\Entity\Namhoc;

class NamHocHelper
{
    /**
     * Get the preferred năm học/học kỳ for the current user
     * Priority: URL params > Session > Default (hienhanh = 1)
     *
     * @param int|null $urlNamhocId
     * @param int|null $urlHocky
     * @return \App\Entity\Namhoc|null Eloquent model (supports both object and array access)
     */
    public static function getPreferredNamHoc($urlNamhocId = null, $urlHocky = null)
    {
        // 1. Check URL parameters first (highest priority)
        if ($urlNamhocId) {
            $nh = Namhoc::select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai', 'batdaunamhoc')

                ->where('id', $urlNamhocId)
                ->first();

            if ($nh) {
                // Override học kỳ if provided in URL
                if ($urlHocky) {
                    $nh->hocky = $urlHocky;
                }

                // Save to session for future use
                session()->put('admin_namhoc_id', $nh->id);
                session()->put('admin_hocky', $nh->hocky);

                return $nh;
            }
        }

        // 2. Check session (medium priority)
        $sessionNamhocId = session('admin_namhoc_id');
        $sessionHocky = session('admin_hocky');

        if ($sessionNamhocId) {
            $nh = Namhoc::select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai', 'batdaunamhoc')

                ->where('id', $sessionNamhocId)
                ->first();

            if ($nh) {
                // Use session học kỳ or override from URL
                $nh->hocky = $urlHocky ?? $sessionHocky ?? $nh->hocky;

                // Update session if học kỳ changed
                if ($urlHocky) {
                    session()->put('admin_hocky', $urlHocky);
                }

                return $nh;
            }
        }

        // 3. Fallback to default (hienhanh = 1)
        $nh = Namhoc::select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai', 'batdaunamhoc')

            ->where('hienhanh', 1)
            ->first();

        // Save default to session
        if ($nh) {
            session()->put('admin_namhoc_id', $nh->id);
            session()->put('admin_hocky', $nh->hocky);

            return $nh;
        }

        return null;
    }

    /**
     * Set user's preferred năm học/học kỳ in session
     *
     * @param int $namhocId
     * @param int $hocky
     * @return bool
     */
    public static function setPreference($namhocId, $hocky)
    {
        session()->put('admin_namhoc_id', $namhocId);
        session()->put('admin_hocky', $hocky);

        return true;
    }

    /**
     * Clear user's preference from session
     *
     * @return bool
     */
    public static function clearPreference()
    {
        session()->forget('admin_namhoc_id');
        session()->forget('admin_hocky');

        return true;
    }

    /**
     * Get current teaching week number based on academic year start.
     * This is the SINGLE source of truth for week calculation across the app.
     *
     * @param int|null $overrideTuan Optional override (e.g. from $_GET['tuan'])
     * @return int Current week number (fallback to 22 if > 200, fallback to 0 on error)
     */
    public static function getCurrentWeek(?int $overrideTuan = null): int
    {
        if (null !== $overrideTuan) {
            return $overrideTuan > 200 ? 22 : $overrideTuan;
        }

        try {
            $nh = self::getPreferredNamHoc();

            if (!$nh || empty($nh->batdaunamhoc)) {
                return 0;
            }

            $ngaybatdau = strtotime($nh->batdaunamhoc);
            $khoangcach = time() - $ngaybatdau;
            $week = (int)ceil(($khoangcach / (60 * 60 * 24)) / 7);

            return $week > 200 ? 22 : $week;
        } catch (\Exception $e) {
            return 0;
        }
    }
}

