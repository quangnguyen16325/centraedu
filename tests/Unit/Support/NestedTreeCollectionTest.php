<?php

namespace Tests\Unit\Support;

use App\Entity\TieuChiChiTiet;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class NestedTreeCollectionTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        DB::purge('sqlite');

        Schema::create('table_drl_tieuchichitiet', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('MauTieuChi_Id');
            $table->string('TenTieuChi');
            $table->string('TenKhongDau')->nullable();
            $table->float('SoDiem')->default(0);
            $table->boolean('isDiemHocTap')->default(false);
            $table->string('Css')->nullable();
            $table->integer('parent_id')->nullable();
            $table->unsignedInteger('_lft')->default(0);
            $table->unsignedInteger('_rgt')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Verify TieuChiChiTiet builds nested trees and flat trees identically to nestedset.
     *
     * @return void
     */
    public function testBuildsNestedAndFlatTreeForTieuChiChiTiet(): void
    {
        $root = new TieuChiChiTiet([
            'MauTieuChi_Id' => 1,
            'TenTieuChi' => 'Muc 1',
            'TenKhongDau' => 'muc-1',
            'SoDiem' => 0,
            'isDiemHocTap' => false,
            'Css' => '',
        ]);
        $root->save();

        $child = new TieuChiChiTiet([
            'MauTieuChi_Id' => 1,
            'TenTieuChi' => 'Muc 1.1',
            'TenKhongDau' => 'muc-1-1',
            'SoDiem' => 10,
            'isDiemHocTap' => false,
            'Css' => '',
        ]);
        $child->parent_id = $root->id;
        $child->save();

        $grandChild = new TieuChiChiTiet([
            'MauTieuChi_Id' => 1,
            'TenTieuChi' => 'Muc 1.1.1',
            'TenKhongDau' => 'muc-1-1-1',
            'SoDiem' => 5,
            'isDiemHocTap' => false,
            'Css' => '',
        ]);
        $grandChild->parent_id = $child->id;
        $grandChild->save();

        $all = TieuChiChiTiet::query()->where('MauTieuChi_Id', 1)->get();
        $tree = $all->toTree();

        $this->assertCount(1, $tree);
        $this->assertSame('Muc 1', $tree->first()->TenTieuChi);
        $this->assertCount(1, $tree->first()->children);
        $this->assertSame('Muc 1.1', $tree->first()->children->first()->TenTieuChi);
        $this->assertCount(1, $tree->first()->children->first()->children);
        $this->assertSame('Muc 1.1.1', $tree->first()->children->first()->children->first()->TenTieuChi);

        $flat = $all->toFlatTree();
        $this->assertSame(['Muc 1', 'Muc 1.1', 'Muc 1.1.1'], $flat->pluck('TenTieuChi')->all());
    }
}
