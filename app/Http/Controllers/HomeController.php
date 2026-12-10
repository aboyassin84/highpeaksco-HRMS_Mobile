<?php

namespace App\Http\Controllers;

use App\Models\Hadith;
use App\Models\TotalStat;
use App\Models\Visitor;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // الصفحة الرئيسية (بعد التعديل)
    public function index()
    {
        $randomHadith = Hadith::inRandomOrder()->first();
        $totalDeeds = session('total_deeds', 0);
        $participants = session('participants', 1);
        $treeLevel = floor($totalDeeds / 10);
        
        // حساب اسم المرتبة
        if ($totalDeeds >= 1000) {
            $rankName = "🏆 فائز بالجنة";
        } elseif ($totalDeeds >= 750) {
            $rankName = "🌙 قمر الصالحين";
        } elseif ($totalDeeds >= 500) {
            $rankName = "✨ نور السالكين";
        } elseif ($totalDeeds >= 250) {
            $rankName = "🌸 زهرة العابدين";
        } elseif ($totalDeeds >= 100) {
            $rankName = "🌿 غرس صالح";
        } else {
            $rankName = "🌱 بذرة إيمان";
        }
        
        $totalInstallations = TotalStat::getValue('total_installations');
        
        // هذه البيانات لم تعد تستخدم في الصفحة الرئيسية الجديدة، لكننا سنبقيها للتوافق
        $reciters = [
            'ar.alafasy' => 'مشاري راشد العفاسي',
            'ar.abdulbasit' => 'عبد الباسط عبد الصمد',
            'ar.sudais' => 'عبد الرحمن السديس',
            'ar.ghamdi' => 'سعد الغامدي',
        ];
        
        // تغيير الـ view إلى home.blade.php الجديد
        return view('home', compact('randomHadith', 'totalDeeds', 'participants', 'treeLevel', 'reciters', 'rankName', 'totalInstallations'));
    }
    
    // صفحة المصحف
    public function quran()
    {
        return view('quran');
    }
    
    // صفحة الأحاديث
    public function hadiths()
    {
        return view('hadiths');
    }
    
    /**
 * عرض صفحة السبحة.
 *
 * @return \Illuminate\View\View
 */
public function tasbeeh()
{
    return view('tasbeeh');
}

    // بقية الدوال كما هي دون تغيير...
    public function addDeed(Request $request)
    {
        $points = $request->input('points', 1);
        $current = session('total_deeds', 0);
        $newTotal = $current + $points;
        
        session(['total_deeds' => $newTotal]);
        
        if($newTotal % 100 === 0 && $newTotal > 0) {
            $participants = session('participants', 1);
            session(['participants' => $participants + 1]);
        }
        
        return response()->json([
            'success' => true,
            'total' => $newTotal,
            'treeLevel' => floor($newTotal / 10),
            'participants' => session('participants', 1)
        ]);
    }
    
    public function addPrayer(Request $request)
    {
        $prayer = $request->input('prayer');
        $prayers = session('prayers', []);
        array_unshift($prayers, [
            'text' => $prayer,
            'date' => now()->format('Y-m-d H:i')
        ]);
        
        $prayers = array_slice($prayers, 0, 30);
        session(['prayers' => $prayers]);
        
        return response()->json(['success' => true, 'prayers' => $prayers]);
    }
    
    public function getPrayers()
    {
        return response()->json(session('prayers', []));
    }
    
    public function getRandomHadith()
    {
        $hadith = Hadith::inRandomOrder()->first();
        return response()->json($hadith);
    }
    
    public function getHadith($id)
    {
        $hadith = Hadith::findOrFail($id);
        return response()->json($hadith);
    }
    
    public function trackInstallation()
    {
        TotalStat::add('total_installations', 1);
        return response()->json(['success' => true]);
    }
    
    public function getStats()
    {
        return response()->json([
            'total_installations' => TotalStat::getValue('total_installations')
        ]);
    }
    
}