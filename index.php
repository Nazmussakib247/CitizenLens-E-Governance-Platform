<?php
// -------------------------------------------------
// Session and Authentication Handling
// -------------------------------------------------
session_start(); 

// --- 🔥 New User Demo  ---
$demo_users = [
    'user@demo.com' => [
        'password_hash' => password_hash('123456', PASSWORD_DEFAULT), 
        'name' => 'Demo User',
        'nid' => '1234567890',
        'address' => 'বাড়ি ১২৩, রোড ৪, সেক্টর ৫, উত্তরা, ঢাকা'
    ]
];
// --- Page and LogIn Variable ---
$page = $_GET['page'] ?? 'home'; $login_error = ''; $register_success = $_GET['register_success'] ?? false;
// --- LogOut ---
if ($page == 'logout') { session_unset(); session_destroy(); header('Location: index.php?page=home'); exit; }
// --- LogIn Handler ---
if (isset($_POST['login'])) {
    $email = $_POST['email']; $password = $_POST['password'];
    if (isset($demo_users[$email]) && password_verify($password, $demo_users[$email]['password_hash'])) {
        $_SESSION['user_logged_in'] = true; 
        $_SESSION['user_name'] = $demo_users[$email]['name']; 
        $_SESSION['user_email'] = $email;
        $redirect_to = $_SESSION['redirect_url'] ?? 'index.php?page=home';
        unset($_SESSION['redirect_url']); header("Location: $redirect_to"); exit;
    } else { $login_error = 'দুঃখিত, আপনার ইমেইল বা পাসওয়ার্ড সঠিক নয়।'; }
}
// --- Registration Handler ---
if (isset($_POST['register'])) { header('Location: index.php?page=biometric'); exit; }
// ---LogIn Checker ---
function isLoggedIn() { return isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true; }

// -------------------------------------------------
// Data Simulation for Services and Offices
// -------------------------------------------------
$providers = [
    ['id' => 'police', 'logo' => 'https://placehold.co/100x100/dcfce7/166534?text=Police', 'name' => 'Bangladesh Police', 'description' => 'Public safety and law enforcement.', 'rating' => 5],
    ['id' => 'health', 'logo' => 'https://placehold.co/100x100/fee2e2/991b1b?text=Health', 'name' => 'Ministry of Health', 'description' => 'Public health and family welfare.', 'rating' => 4],
    ['id' => 'brta', 'logo' => 'https://placehold.co/100x100/dbeafe/1e40af?text=BRTA', 'name' => 'BRTA', 'description' => 'Road Transport Authority services.', 'rating' => 3],
    ['id' => 'local_govt', 'logo' => 'https://placehold.co/100x100/f5f3ff/4338ca?text=Govt', 'name' => 'স্থানীয় সরকার', 'description' => 'ইউনিয়ন, উপজেলা এবং সংসদ সদস্য।', 'rating' => 4],
    ['id' => 'roads', 'logo' => 'https://placehold.co/100x100/ffedd5/9a3412?text=Roads', 'name' => 'Roads and Highways', 'description' => 'Manage national road networks.', 'rating' => 3],
    ['id' => 'nid', 'logo' => 'https://placehold.co/100x100/e0e7ff/3730a3?text=NID', 'name' => 'NID Services', 'description' => 'National ID card services.', 'rating' => 5],
    ['id' => 'bpdb', 'logo' => 'https://placehold.co/100x100/fef3c7/b45309?text=Power', 'name' => 'BPDB', 'description' => 'Bangladesh Power Development Board.', 'rating' => 4],
    ['id' => 'education', 'logo' => 'https://placehold.co/100x100/ecfdf5/047857?text=Edu', 'name' => 'Ministry of Education', 'description' => 'Manages educational policies.', 'rating' => 5],
    ['id' => 'passport', 'logo' => 'https://placehold.co/100x100/f3e8ff/581c87?text=Passport', 'name' => 'Passport Office', 'description' => 'Passport and immigration services.', 'rating' => 4],
];
$health_locations = ['ঢাকা' => ['ঢাকা' => ['সাভার', 'ঢাকা মেডিকেল']]];
$hospitals = [['id' => 1, 'name' => 'সাভার উপজেলা স্বাস্থ্য কমপ্লেক্স', 'division' => 'ঢাকা', 'district' => 'ঢাকা', 'upazila' => 'সাভার', 'rating' => 4, 'address' => 'সাভার বাজার রোড, ঢাকা'], ['id' => 3, 'name' => 'ঢাকা মেডিকেল কলেজ হাসপাতাল', 'division' => 'ঢাকা', 'district' => 'ঢাকা', 'upazila' => 'ঢাকা মেডিকেল', 'rating' => 5, 'address' => 'বকশিবাজার, ঢাকা']];
$police_locations = ['ঢাকা' => ['ঢাকা' => ['রমনা', 'গুলশান']]];
$police_stations = [['id' => 1, 'name' => 'রমনা মডেল থানা', 'division' => 'ঢাকা', 'district' => 'ঢাকা', 'upazila' => 'রমনা', 'rating' => 5, 'address' => '১ নিউ বেইলি রোড, রমনা, ঢাকা'], ['id' => 2, 'name' => 'গুলশান থানা', 'division' => 'ঢাকা', 'district' => 'ঢাকা', 'upazila' => 'গুলশান', 'rating' => 4, 'address' => 'রোড ১১৩, গুলশান ২, ঢাকা']];
$brta_locations = ['ঢাকা' => ['ঢাকা' => ['মিরপুর']]];
$brta_offices = [['id' => 1, 'name' => 'বিআরটিএ মিরপুর', 'division' => 'ঢাকা', 'district' => 'ঢাকা', 'upazila' => 'মিরপুর', 'rating' => 3, 'address' => 'মিরপুর সেকশন ১৩, ঢাকা']];
$local_govt_locations = ['ঢাকা' => ['ঢাকা' => ['সাভার', 'ধামরাই']], 'চট্টগ্রাম' => ['কুমিল্লা' => ['দাউদকান্দি']]];
$upazila_parishads = [['id' => 1001, 'name' => 'সাভার উপজেলা পরিষদ', 'division' => 'ঢাকা', 'district' => 'ঢাকা', 'upazila' => 'সাভার', 'rating' => 5, 'address' => 'সাভার, ঢাকা'], ['id' => 1002, 'name' => 'ধামরাই উপজেলা পরিষদ', 'division' => 'ঢাকা', 'district' => 'ঢাকা', 'upazila' => 'ধামরাই', 'rating' => 4, 'address' => 'ধামরাই, ঢাকা'], ['id' => 1003, 'name' => 'দাউদকান্দি উপজেলা পরিষদ', 'division' => 'চট্টগ্রাম', 'district' => 'কুমিল্লা', 'upazila' => 'দাউদকান্দি', 'rating' => 3, 'address' => 'দাউদকান্দি, কুমিল্লা']];
$union_parishads = [['id' => 2001, 'name' => 'সাভার ইউনিয়ন পরিষদ', 'upazila_id' => 1001, 'rating' => 4, 'address' => 'সাভার, ঢাকা'], ['id' => 2002, 'name' => 'তেঁতুলঝোড়া ইউনিয়ন পরিষদ', 'upazila_id' => 1001, 'rating' => 5, 'address' => 'হেমায়েতপুর, সাভার'], ['id' => 2003, 'name' => 'দাউদকান্দি উত্তর ইউনিয়ন পরিষদ', 'upazila_id' => 1003, 'rating' => 3, 'address' => 'দাউদকান্দি, কুমিল্লা']];
$employees = [
    ['id' => 101, 'name' => 'মোঃ আশরাফুল ইসলাম', 'designation' => 'অফিসার-ইন-চার্জ (ওসি)', 'office_type' => 'police', 'office_id' => 1, 'profile_pic' => 'https://placehold.co/100x100/e0e7ff/3730a3?text=OC', 'ratings' => ['service' => 5, 'behavior' => 4]],
    ['id' => 201, 'name' => 'ডঃ মোঃ আব্দুল্লাহ', 'designation' => 'মেডিসিন বিশেষজ্ঞ', 'office_type' => 'health', 'office_id' => 3, 'profile_pic' => 'https://placehold.co/100x100/dcfce7/166534?text=Dr-A', 'ratings' => ['service' => 5, 'behavior' => 5]],
    ['id' => 301, 'name' => 'মোঃ শফিকুল ইসলাম', 'designation' => 'সহকারী পরিচালক', 'office_type' => 'brta', 'office_id' => 1, 'profile_pic' => 'https://placehold.co/100x100/fef3c7/b45309?text=AD', 'ratings' => ['service' => 3, 'behavior' => 4]],
    ['id' => 404, 'name' => 'অ্যাডভোকেট মোঃ কামরুল ইসলাম', 'designation' => 'সংসদ সদস্য (ঢাকা-১৯)', 'office_type' => 'local_govt_upazila', 'office_id' => 1001, 'profile_pic' => 'https://placehold.co/100x100/f5f3ff/4338ca?text=MP', 'ratings' => ['service' => 5, 'behavior' => 4]],
    ['id' => 403, 'name' => 'জনাব মোঃ হাসিবুর রহমান', 'designation' => 'উপজেলা চেয়ারম্যান, সাভার', 'office_type' => 'local_govt_upazila', 'office_id' => 1001, 'profile_pic' => 'https://placehold.co/100x100/f5f3ff/4338ca?text=UZC', 'ratings' => ['service' => 5, 'behavior' => 5]],
    ['id' => 405, 'name' => 'জনাব মোঃ মাজহারুল ইসলাম', 'designation' => 'উপজেলা নির্বাহী অফিসার (UNO)', 'office_type' => 'local_govt_upazila', 'office_id' => 1001, 'profile_pic' => 'https://placehold.co/100x100/f5f3ff/4338ca?text=UNO', 'ratings' => ['service' => 5, 'behavior' => 5]],
    ['id' => 401, 'name' => 'মোঃ আব্দুল বাতেন', 'designation' => 'ইউনিয়ন চেয়ারম্যান', 'office_type' => 'local_govt_union', 'office_id' => 2001, 'profile_pic' => 'https://placehold.co/100x100/f5f3ff/4338ca?text=CH', 'ratings' => ['service' => 4, 'behavior' => 4]],
    ['id' => 402, 'name' => 'আকলিমা বেগম', 'designation' => 'ইউনিয়ন সদস্য (ওয়ার্ড ৩)', 'office_type' => 'local_govt_union', 'office_id' => 2001, 'profile_pic' => 'https://placehold.co/100x100/f5f3ff/4338ca?text=MB', 'ratings' => ['service' => 3, 'behavior' => 5]],
];
$complaint_statuses = ["যাচাই চলছে", "গৃহীত হয়েছে", "শুনানীর তারিখ নির্ধারিত", "সমাধান হয়েছে"];
$user_complaints = [
    ['id' => 1, 'against' => 'ডঃ মোঃ আব্দুল্লাহ (ID: 201)', 'current_status_index' => 2, 'last_updated' => 'নভেম্বর ৭, ২০২৫'],
    ['id' => 2, 'against' => 'রমনা মডেল থানা (প্রতিষ্ঠান)', 'current_status_index' => 0, 'last_updated' => 'নভেম্বর ৮, ২০২৫'],
    ['id' => 3, 'against' => 'আকলিমা বেগম (ID: 402)', 'current_status_index' => 3, 'last_updated' => 'অক্টোবর ৩০, ২০২৫']
];

// --- 🔥 Demo Announcment ---
$announcements = [
    [
        'id' => 1, 'office_type' => 'police', 'office_id' => 1, // রমনা মডেল থানা
        'title' => 'ট্রাফিক আপডেট: বিশেষ রুট বন্ধ',
        'content' => 'বিশেষ অনুষ্ঠানের কারণে আগামীকাল সকাল ১০টা থেকে দুপুর ২টা পর্যন্ত নিউ বেইলি রোড বন্ধ থাকবে। জ্যাম এড়াতে বিকল্প রুট ব্যবহারের অনুরোধ করা হচ্ছে।',
        'date' => 'নভেম্বর ৮, ২০২৫'
    ],
    [
        'id' => 2, 'office_type' => 'local_govt_upazila', 'office_id' => 1001, // সাভার উপজেলা পরিষদ
        'title' => 'জরুরি বিদ্যুৎ রক্ষণাবেক্ষণ',
        'content' => 'আগামীকাল, ৯ই নভেম্বর, সকাল ৯টা থেকে বিকাল ৪টা পর্যন্ত সাভারের কিছু অংশে (যেমন: সাভার বাজার, হেমায়েতপুর) বিদ্যুৎ সরবরাহ রক্ষণাবেক্ষণ কাজের জন্য বন্ধ থাকবে। সাময়িক অসুবিধার জন্য আমরা দুঃখিত।',
        'date' => 'নভেম্বর ৮, ২০২৫'
    ],
    [
        'id' => 3, 'office_type' => 'health', 'office_id' => 3, // ঢাকা মেডিকেল
        'title' => 'বিনামূল্যে ডেঙ্গু পরীক্ষা',
        'content' => 'ডেঙ্গুর প্রকোপ বৃদ্ধি পাওয়ায়, ঢাকা মেডিকেল কলেজ হাসপাতালে বিনামূল্যে ডেঙ্গু পরীক্ষার (NS1, CBC) ব্যবস্থা করা হয়েছে। সকাল ৯টা থেকে বহির্বিভাগে এই সেবা পাওয়া যাবে।',
        'date' => 'নভেম্বর ৭, ২০২৫'
    ],
];
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CitizenLens Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', 'Noto Sans Bengali', sans-serif; background-color: #f8fafc; }
        .star-rating { display: flex; align-items: center; }
        .star-rating svg { width: 1.25rem; height: 1.25rem; }
        body.login-page { background-color: #e0f2fe; }
        @keyframes scan-line { 0% { transform: translateY(0); } 100% { transform: translateY(240px); } }
        .animate-scan-line { animation: scan-line 2.5s infinite alternate ease-in-out; box-shadow: 0 0 10px 2px rgba(239, 68, 68, 0.7); }
        @keyframes pulse-face { 0%, 100% { opacity: 0.7; transform: scale(1); } 50% { opacity: 1; transform: scale(1.05); } }
        .animate-pulse-face { animation: pulse-face 2s infinite ease-in-out; }
        .map-placeholder { background-image: url('https://placehold.co/600x400/e0e7ff/3730a3?text=Map%20Loading...'); background-size: cover; background-position: center; position: relative; overflow: hidden; }
        .map-overlay { position: absolute; inset: 0; background-color: rgba(0, 0, 0, 0.3); display: flex; flex-direction: column; justify-content: center; align-items: center; }
        .star-rating-input svg { cursor: pointer; transition: color 0.2s; }
        .star-rating-input svg:hover, .star-rating-input svg.selected { color: #facc15; }
        .star-rating-input:hover svg { color: #facc15; }
        .star-rating-input svg:hover ~ svg { color: #d1d5db; }
        @keyframes pulse-slow { 0%, 100% { opacity: 0.6; } 50% { opacity: 1; } }
        .animate-pulse-slow { animation: pulse-slow 2.5s infinite ease-in-out; }
    </style>
</head>
<body class="<?php echo ($page == 'login' || $page == 'register' || $page == 'biometric') ? 'login-page' : ''; ?>">

    <nav class="bg-white shadow-sm sticky top-0 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center">
                    <a href="index.php?page=home" class="flex-shrink-0 flex items-center">
                        <img class="h-14 w-auto" src="logo-removebg-preview.png" alt="CitizenLens Logo">
                    </a>
                    <?php if ($page != 'login' && $page != 'register' && $page != 'biometric'): ?>
                        <a href="index.php?page=home" class="ml-10 text-gray-700 font-medium hover:text-blue-600">হোম</a>
                    <?php endif; ?>
                </div>
                <?php if ($page != 'login' && $page != 'register' && $page != 'biometric'): ?>
                <div class="flex-1 max-w-xl mx-4">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"><svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" /></svg></div>
                        <input id="search" name="search" class="block w-full bg-gray-100 border border-gray-200 rounded-full py-2.5 pl-10 pr-3" placeholder="কর্মকর্তার আইডি দিয়ে সার্চ করুন..." type="search">
                    </div>
                </div>
                <?php endif; ?>
                
                <div class="flex items-center space-x-5 relative">
                    <?php if ($page != 'login' && $page != 'register' && $page != 'biometric'): ?>
                        <button id="qr-scan-button" type="button" class="hidden sm:flex items-center bg-green-500 text-white px-4 py-2 rounded-full font-medium hover:bg-green-600">
                           <svg class="h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.5h16.5a.75.75 0 01.75.75v16.5a.75.75 0 01-.75.75H3.75a.75.75 0 01-.75-.75V5.25a.75.75 0 01.75-.75zm0 0V3.75m0 1.5H5.25m-1.5 0V5.25m0 15V20.25m0-1.5H5.25m13.5-1.5V20.25m0-1.5h-1.5m1.5 0v-1.5m0 1.5h-1.5m-12-15H5.25m0 0V3.75m0 1.5v1.5m13.5 0H20.25m0 0V3.75m0 1.5v1.5M6 6.75h3.75v3.75H6v-3.75zm0 9h3.75v3.75H6v-3.75zm9 0h3.75v3.75h-3.75v-3.75zm0-9h3.75v3.75h-3.75V6.75z" /></svg>
                           QR স্ক্যান
                        </button>
                        <button id="notification-button" type="button" class="text-gray-500 hover:text-gray-700 p-1 rounded-full relative">
                            <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.31 5.072A23.847 23.847 0 008.143 17.082M12 21a3 3 0 003-3H9a3 3 0 003 3z" /></svg>
                            <?php if (isLoggedIn() && !empty($user_complaints)): ?>
                                <span class="absolute top-0 right-0 block h-2 w-2 rounded-full bg-red-500 ring-2 ring-white"></span>
                            <?php endif; ?>
                        </button>
                        <div id="notification-dropdown" class="hidden absolute top-full right-0 mt-3 w-96 bg-white rounded-lg shadow-xl border border-gray-200 z-50">
                            <div class="p-4 border-b border-gray-100"><h4 class="text-lg font-semibold text-gray-800">আপনার অভিযোগের আপডেট</h4></div>
                            <?php if (isLoggedIn()): ?>
                                <div class="p-4 space-y-4 max-h-96 overflow-y-auto">
                                    <?php if (empty($user_complaints)): ?>
                                        <p class="text-gray-600 text-center py-4">আপনার কোনো অভিযোগ নেই।</p>
                                    <?php else: ?>
                                        <?php foreach ($user_complaints as $complaint): ?>
                                            <div class="border-b pb-4 last:border-b-0">
                                                <p class="text-sm font-semibold text-gray-800">অভিযোগ: <?php echo htmlspecialchars($complaint['against']); ?></p>
                                                <p class="text-xs text-gray-500 mb-3">আপডেট: <?php echo htmlspecialchars($complaint['last_updated']); ?></p>
                                                <div class="flex items-center -mx-2">
                                                    <?php foreach ($complaint_statuses as $index => $status): 
                                                        $is_complete = $index < $complaint['current_status_index']; $is_current = $index == $complaint['current_status_index'];
                                                        $color = 'bg-gray-300'; if ($is_complete) $color = 'bg-green-500'; if ($is_current) $color = 'bg-blue-500 animate-pulse';
                                                    ?>
                                                    <div class="flex-1 px-2 text-center">
                                                        <div class="w-full h-1.5 <?php echo $color; ?> rounded-full mb-1"></div>
                                                        <p class="text-xs <?php echo $is_current ? 'font-bold text-blue-600' : 'text-gray-500'; ?>" style="font-size: 10px; line-height: 1.2;"><?php echo htmlspecialchars($status); ?></p>
                                                    </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <p class="text-gray-600 text-center p-6">আপডেট দেখতে অনুগ্রহ করে <a href="index.php?page=login" class="text-blue-600 font-medium">লগইন</a> করুন।</p>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    <?php if (isLoggedIn()): ?>
                        <div class="flex items-center space-x-4"> <a href="index.php?page=profile" title="আমার প্রোফাইল" class="p-1 rounded-full hover:bg-gray-100 transition-colors">
                                 <img class="h-9 w-9 rounded-full" src="https://placehold.co/40x40/e0e7ff/3730a3?text=<?php echo substr($_SESSION['user_name'], 0, 1); ?>" alt="User profile">
                             </a>
                             <a href="index.php?page=logout" class="text-sm font-medium text-gray-600 hover:text-red-500">লগআউট</a>
                        </div>
                    <?php else: ?>
                        <div class="flex items-center space-x-3">
                             <a href="index.php?page=login" class="text-sm font-medium text-gray-600 hover:text-blue-500">লগইন</a>
                             <a href="index.php?page=register" class="text-sm font-medium bg-blue-600 text-white px-4 py-2 rounded-full hover:bg-blue-700">রেজিস্টার</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <main class="<?php echo ($page == 'login' || $page == 'register' || $page == 'biometric') ? '' : 'max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12'; ?>">

        <?php 
        // --- PHP Function for STAR rating  ---
        function renderStarRating($rating) {
            $stars_html = '<div class="star-rating">';
            for ($i = 0; $i < 5; $i++) { $class = ($i < $rating) ? 'text-yellow-400' : 'text-gray-300'; $stars_html .= "<svg class=\"$class\" xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 20 20\" fill=\"currentColor\"><path d=\"M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z\" /></svg>"; }
            $stars_html .= '</div>'; return $stars_html;
        }

        // -------------------------------------------------
        // Unchanged Login and Registration Pages
        // -------------------------------------------------
        if ($page == 'login'): 
        ?>
            <div class="flex flex-col items-center justify-center min-h-screen py-12" style="margin-top: -6rem;"> 
                <div class="w-full max-w-md bg-white p-8 rounded-2xl shadow-xl">
                    <h2 class="text-2xl font-semibold text-gray-800 text-center mb-6">লগইন করুন</h2>
                    <?php if ($login_error): ?><div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4"><?php echo $login_error; ?></div><?php endif; ?>
                    <?php if ($register_success): ?><div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">সিমুলেশন সফল! এখন ডেমো অ্যাকাউন্ট দিয়ে লগইন করুন।</div><?php endif; ?>
                    <form action="index.php?page=login" method="POST">
                        <div class="mb-4"><label for="email" class="block text-sm font-medium text-gray-700 mb-1">ইমেইল</label><input type="email" id="email" name="email" class="block w-full rounded-md border-gray-300 shadow-sm p-2.5" value="user@demo.com" required></div>
                        <div class="mb-6"><label for="password" class="block text-sm font-medium text-gray-700 mb-1">পাসওয়ার্ড</label><input type="password" id="password" name="password" class="block w-full rounded-md border-gray-300 shadow-sm p-2.5" value="123456" required></div>
                        <button type="submit" name="login" class="w-full bg-blue-600 text-white py-3 rounded-lg font-medium hover:bg-blue-700">লগইন</button>
                    </form>
                    <div class="text-center mt-6"><p class="text-sm text-gray-600">অ্যাকাউন্ট নেই? <a href="index.php?page=register" class="font-medium text-blue-600 hover:text-blue-500">এখানে রেজিস্ট্রেশন করুন</a></p></div>
                </div>
                 <p class="text-center text-gray-600 mt-4 text-sm">(ডেমো: <b>user@demo.com</b> | পাসওয়ার্ড: <b>123456</b>)</p>
            </div>
        <?php elseif ($page == 'register'): ?>
            <div class="flex flex-col items-center justify-center min-h-screen py-12" style="margin-top: -6rem;">
                <div class="w-full max-w-lg bg-white p-8 rounded-2xl shadow-xl">
                    <h2 class="text-2xl font-semibold text-gray-800 text-center mb-6">নতুন অ্যাকাউন্ট খুলুন</h2>
                    <form action="index.php?page=register" method="POST">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div><label for="name" class="block text-sm font-medium text-gray-700 mb-1">পুরো নাম</label><input type="text" id="name" name="name" class="block w-full rounded-md border-gray-300 shadow-sm p-2.5" required></div>
                            <div><label for="email" class="block text-sm font-medium text-gray-700 mb-1">ইমেইল</label><input type="email" id="email" name="email" class="block w-full rounded-md border-gray-300 shadow-sm p-2.5" required></div>
                            <div><label for="nid" class="block text-sm font-medium text-gray-700 mb-1">জাতীয় পরিচয়পত্র (NID)</label><input type="text" id="nid" name="nid" class="block w-full rounded-md border-gray-300 shadow-sm p-2.5" required></div>
                            <div><label for="birth_cert" class="block text-sm font-medium text-gray-700 mb-1">জন্মনিবন্ধন নম্বর</label><input type="text" id="birth_cert" name="birth_cert" class="block w-full rounded-md border-gray-300 shadow-sm p-2.5" required></div>
                            <div class="md:col-span-2"><label for="password" class="block text-sm font-medium text-gray-700 mb-1">পাসওয়ার্ড</label><input type="password" id="password" name="password" class="block w-full rounded-md border-gray-300 shadow-sm p-2.5" required></div>
                        </div>
                        <button type="submit" name="register" class="w-full bg-blue-600 text-white py-3 rounded-lg font-medium hover:bg-blue-700 mt-6">পরবর্তী ধাপ (বায়োমেট্রিক)</button>
                    </form>
                    <div class="text-center mt-6"><p class="text-sm text-gray-600">অ্যাকাউন্ট আছে? <a href="index.php?page=login" class="font-medium text-blue-600 hover:text-blue-500">এখানে লগইন করুন</a></p></div>
                </div>
            </div>
        <?php elseif ($page == 'biometric'): ?>
            <div class="flex flex-col items-center justify-center min-h-screen py-12" style="margin-top: -6rem;">
                <div class="w-full max-w-md bg-white p-8 rounded-2xl shadow-xl text-center">
                    <h2 class="text-2xl font-semibold text-gray-800 text-center mb-4">বায়োমেট্রিক ভেরিফিকেশন</h2>
                    <p class="text-gray-600 mb-6">আপনার NID তথ্যের সাথে বায়োমেট্রিক তথ্য (ফিঙ্গারপ্রিন্ট) মেলানো হবে। এটি একটি ডেমো প্রক্রিয়া।</p>
                    <svg class="w-32 h-32 text-blue-500 mx-auto mb-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M7.864 4.243A7.5 7.5 0 0119.5 10.5c0 2.92-.556 5.709-1.587 8.187-2.148 4.66-6.146 8.8-11.317 8.8S.556 23.347.5 18.687C-.556 15.709 0 12.92 0 10.5 0 7.064 1.703 4.062 4.5 2.441" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M12 10.5v1.5m0 3v.01M5.12 7.64a.75.75 0 10-1.06-1.06l-.07.07a.75.75 0 001.06 1.06l.07-.07zM17.9 14.8a.75.75 0 10-1.06 1.06l.07.07a.75.75 0 001.06-1.06l-.07-.07z" /></svg>
                    <a href="index.php?page=login&register_success=true" class="w-full block bg-green-600 text-white py-3 rounded-lg font-medium hover:bg-green-700">ভেরিফিকেশন সিমুলেট করুন (ক্লিক করুন)</a>
                </div>
            </div>

        <?php 
        // -------------------------------------------------
        //  Home Page with Service Providers and Analytics
        // -------------------------------------------------
        elseif ($page == 'home'): 
        
            // --- অ্যানালিটিক্স ড্যাশবোর্ডের জন্য ডাটা প্রস্তুতি ---
            // Top 5 Police Stations
            $police_sorted = $police_stations;
            usort($police_sorted, function($a, $b) { return $b['rating'] <=> $a['rating']; });
            $top_5_police = array_slice($police_sorted, 0, 5);
            $top_police_labels = json_encode(array_column($top_5_police, 'name'));
            $top_police_data = json_encode(array_column($top_5_police, 'rating'));
            // Bottom 3 Union Parishads
            $union_sorted = $union_parishads;
            usort($union_sorted, function($a, $b) { return $a['rating'] <=> $b['rating']; });
            $bottom_3_union = array_slice($union_sorted, 0, 3);
            $bottom_union_labels = json_encode(array_column($bottom_3_union, 'name'));
            $bottom_union_data = json_encode(array_column($bottom_3_union, 'rating'));
            // --- End Data preperation ---
        ?>
            <h1 class="text-3xl font-bold text-gray-900 mb-8">সরকারি সেবাদাতা প্রতিষ্ঠান</h1>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                <?php
                foreach ($providers as $provider):
                    $link = '#'; 
                    if ($provider['id'] == 'health') $link = 'index.php?page=health';
                    elseif ($provider['id'] == 'police') $link = 'index.php?page=police';
                    elseif ($provider['id'] == 'brta') $link = 'index.php?page=brta';
                    elseif ($provider['id'] == 'local_govt') $link = 'index.php?page=local_govt';
                ?>
                <a href="<?php echo $link; ?>" class="block bg-white p-6 rounded-2xl shadow-lg hover:shadow-2xl transition-shadow duration-300 <?php echo ($link == '#') ? 'opacity-60 cursor-not-allowed' : ''; ?>">
                    <img src="<?php echo htmlspecialchars($provider['logo']); ?>" alt="<?php echo htmlspecialchars($provider['name']); ?> Logo" class="w-24 h-24 mx-auto mb-4 rounded-full object-contain border">
                    <h3 class="text-xl font-semibold text-gray-900 text-center mb-2"><?php echo htmlspecialchars($provider['name']); ?></h3>
                    <p class="text-gray-600 text-center text-sm mb-4 h-10"><?php echo htmlspecialchars($provider['description']); ?></p>
                    <div class="flex justify-center items-center mb-4"><?php echo renderStarRating($provider['rating']); ?></div>
                </a>
                <?php endforeach; ?>
            </div>

            <div class="mt-16">
                <h2 class="text-3xl font-bold text-gray-900 mb-8">📈 অ্যানালিটিক্স ড্যাশবোর্ড</h2>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div class="bg-white p-6 rounded-lg shadow-lg">
                        <h3 class="text-xl font-semibold text-gray-800 mb-4">সবচেয়ে বেশি রেটিং প্রাপ্ত ৫টি থানা</h3>
                        <div class="h-64 sm:h-80">
                            <canvas id="topPoliceChart"></canvas>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow-lg">
                        <h3 class="text-xl font-semibold text-gray-800 mb-4">সবচেয়ে কম রেটিং প্রাপ্ত ৩টি ইউনিয়ন পরিষদ</h3>
                        <div class="h-64 sm:h-80">
                            <canvas id="bottomUnionChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Chart 1: Top Police Stations
                const ctxPolice = document.getElementById('topPoliceChart');
                if (ctxPolice) {
                    new Chart(ctxPolice, {
                        type: 'bar',
                        data: {
                            labels: <?php echo $top_police_labels; ?>,
                            datasets: [{
                                label: 'রেটিং',
                                data: <?php echo $top_police_data; ?>,
                                backgroundColor: 'rgba(37, 99, 235, 0.6)',
                                borderColor: 'rgba(37, 99, 235, 1)',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            indexAxis: 'y', 
                            scales: {
                                x: { beginAtZero: true, max: 5 }
                            },
                            plugins: {
                                legend: { display: false }
                            }
                        }
                    });
                }

                // Chart 2: Bottom Union Parishads
                const ctxUnion = document.getElementById('bottomUnionChart');
                if (ctxUnion) {
                    new Chart(ctxUnion, {
                        type: 'bar',
                        data: {
                            labels: <?php echo $bottom_union_labels; ?>,
                            datasets: [{
                                label: 'রেটিং',
                                data: <?php echo $bottom_union_data; ?>,
                                backgroundColor: 'rgba(220, 38, 38, 0.6)',
                                borderColor: 'rgba(220, 38, 38, 1)',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            indexAxis: 'y',
                            scales: {
                                x: { beginAtZero: true, max: 5 }
                            },
                            plugins: {
                                legend: { display: false }
                            }
                        }
                    });
                }
            });
            </script>

        <?php 
        // -------------------------------------------------
        //  Health Service Providers Page
        // -------------------------------------------------
        elseif ($page == 'health'): /* ... (Health page) ... */ ?>
            <div class="flex justify-between items-center mb-8"><h1 class="text-3xl font-bold text-gray-900">হসপিটালসমূহ</h1><a href="index.php?page=home" class="text-blue-600 hover:text-blue-800 font-medium">&larr; ড্যাশবোর্ডে ফিরে যান</a></div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8 p-6 bg-white rounded-lg shadow">
                 <div><label for="filter-division-health" class="block text-sm font-medium text-gray-700 mb-1">বিভাগ</label><select id="filter-division-health" class="block w-full rounded-md border-gray-300 shadow-sm"><option value="">সব বিভাগ</option></select></div>
                <div><label for="filter-district-health" class="block text-sm font-medium text-gray-700 mb-1">জেলা</label><select id="filter-district-health" class="block w-full rounded-md border-gray-300 shadow-sm" disabled><option value="">সব জেলা</option></select></div>
                <div><label for="filter-upazila-health" class="block text-sm font-medium text-gray-700 mb-1">উপজেলা/থানা</label><select id="filter-upazila-health" class="block w-full rounded-md border-gray-300 shadow-sm" disabled><option value="">সব উপজেলা</option></select></div>
            </div>
            <div id="health-list" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"></div>
            <div id="no-results-health" class="text-center text-gray-500 py-10 hidden">কোনো হসপিটাল খুঁজে পাওয়া যায়নি।</div>
            <script>
                (function() {
                    const allLocations_health = <?php echo json_encode($health_locations); ?>; const allItems_health = <?php echo json_encode($hospitals); ?>;
                    const divisionSelect_health = document.getElementById('filter-division-health'); const districtSelect_health = document.getElementById('filter-district-health'); const upazilaSelect_health = document.getElementById('filter-upazila-health');
                    const itemListDiv_health = document.getElementById('health-list'); const noResultsDiv_health = document.getElementById('no-results-health');
                    function renderStarRatingJS(rating) { let s = ''; for (let i = 0; i < 5; i++) { s += `<svg class="w-5 h-5 ${i < rating ? 'text-yellow-400' : 'text-gray-300'}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>`; } return s; }
                    function renderItems_health() {
                        const div = divisionSelect_health.value; const dis = districtSelect_health.value; const upa = upazilaSelect_health.value;
                        const filteredItems = allItems_health.filter(h => (!div || h.division === div) && (!dis || h.district === dis) && (!upa || h.upazila === upa));
                        itemListDiv_health.innerHTML = ''; noResultsDiv_health.classList.add('hidden');
                        if (filteredItems.length === 0) { noResultsDiv_health.classList.remove('hidden'); } else {
                            filteredItems.forEach(h => { itemListDiv_health.innerHTML += `<a href="index.php?page=office_detail&type=health&id=${h.id}" class="block bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow"><h4 class="text-lg font-semibold text-blue-700 mb-2">${h.name}</h4><p class="text-sm text-gray-600 mb-4">${h.address}</p><div class="flex items-center justify-between"><div class="flex">${renderStarRatingJS(h.rating)}</div><span class="text-xs bg-gray-100 text-gray-700 px-3 py-1 rounded-full">বিস্তারিত দেখুন</span></div></a>`; });
                        }
                    }
                    if(divisionSelect_health) { Object.keys(allLocations_health).forEach(division => { divisionSelect_health.innerHTML += `<option value="${division}">${division}</option>`; });
                        divisionSelect_health.addEventListener('change', () => { districtSelect_health.innerHTML = '<option value="">সব জেলা</option>'; upazilaSelect_health.innerHTML = '<option value="">সব উপজেলা</option>'; if (divisionSelect_health.value) { districtSelect_health.disabled = false; upazilaSelect_health.disabled = true; Object.keys(allLocations_health[divisionSelect_health.value]).forEach(district => { districtSelect_health.innerHTML += `<option value="${district}">${district}</option>`; }); } else { districtSelect_health.disabled = true; upazilaSelect_health.disabled = true; } renderItems_health(); });
                        districtSelect_health.addEventListener('change', () => { upazilaSelect_health.innerHTML = '<option value="">সব উপজেলা</option>'; if (districtSelect_health.value) { upazilaSelect_health.disabled = false; allLocations_health[divisionSelect_health.value][districtSelect_health.value].forEach(upazila => { upazilaSelect_health.innerHTML += `<option value="${upazila}">${upazila}</option>`; }); } else { upazilaSelect_health.disabled = true; } renderItems_health(); });
                        upazilaSelect_health.addEventListener('change', renderItems_health); document.addEventListener('DOMContentLoaded', renderItems_health);
                    }
                })();
            </script>
        <?php elseif ($page == 'police'): /* ... (Police page) ... */ ?>
            <div class="flex justify-between items-center mb-8"><h1 class="text-3xl font-bold text-gray-900">থানাসমূহ</h1><a href="index.php?page=home" class="text-blue-600 hover:text-blue-800 font-medium">&larr; ড্যাশবোর্ডে ফিরে যান</a></div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8 p-6 bg-white rounded-lg shadow">
                 <div><label for="filter-division-police" class="block text-sm font-medium text-gray-700 mb-1">বিভাগ</label><select id="filter-division-police" class="block w-full rounded-md border-gray-300 shadow-sm"><option value="">সব বিভাগ</option></select></div>
                <div><label for="filter-district-police" class="block text-sm font-medium text-gray-700 mb-1">জেলা</label><select id="filter-district-police" class="block w-full rounded-md border-gray-300 shadow-sm" disabled><option value="">সব জেলা</option></select></div>
                <div><label for="filter-upazila-police" class="block text-sm font-medium text-gray-700 mb-1">থানা</label><select id="filter-upazila-police" class="block w-full rounded-md border-gray-300 shadow-sm" disabled><option value="">সব থানা</option></select></div>
            </div>
            <div id="police-list" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"></div>
            <div id="no-results-police" class="text-center text-gray-500 py-10 hidden">কোনো থানা খুঁজে পাওয়া যায়নি।</div>
            <script>
                (function() {
                    const allLocations_police = <?php echo json_encode($police_locations); ?>; const allItems_police = <?php echo json_encode($police_stations); ?>;
                    const divisionSelect_police = document.getElementById('filter-division-police'); const districtSelect_police = document.getElementById('filter-district-police'); const upazilaSelect_police = document.getElementById('filter-upazila-police');
                    const itemListDiv_police = document.getElementById('police-list'); const noResultsDiv_police = document.getElementById('no-results-police');
                    function renderStarRatingJS(rating) { let s = ''; for (let i = 0; i < 5; i++) { s += `<svg class="w-5 h-5 ${i < rating ? 'text-yellow-400' : 'text-gray-300'}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>`; } return s; }
                    function renderItems_police() {
                        const div = divisionSelect_police.value; const dis = districtSelect_police.value; const upa = upazilaSelect_police.value;
                        const filteredItems = allItems_police.filter(h => (!div || h.division === div) && (!dis || h.district === dis) && (!upa || h.upazila === upa));
                        itemListDiv_police.innerHTML = ''; noResultsDiv_police.classList.add('hidden');
                        if (filteredItems.length === 0) { noResultsDiv_police.classList.remove('hidden'); } else {
                            filteredItems.forEach(h => { itemListDiv_police.innerHTML += `<a href="index.php?page=office_detail&type=police&id=${h.id}" class="block bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow"><h4 class="text-lg font-semibold text-blue-700 mb-2">${h.name}</h4><p class="text-sm text-gray-600 mb-4">${h.address}</p><div class="flex items-center justify-between"><div class="flex">${renderStarRatingJS(h.rating)}</div><span class="text-xs bg-gray-100 text-gray-700 px-3 py-1 rounded-full">বিস্তারিত দেখুন</span></div></a>`; });
                        }
                    }
                    if(divisionSelect_police) { Object.keys(allLocations_police).forEach(division => { divisionSelect_police.innerHTML += `<option value="${division}">${division}</option>`; });
                        divisionSelect_police.addEventListener('change', () => { districtSelect_police.innerHTML = '<option value="">সব জেলা</option>'; upazilaSelect_police.innerHTML = '<option value="">সব থানা</option>'; if (divisionSelect_police.value) { districtSelect_police.disabled = false; upazilaSelect_police.disabled = true; Object.keys(allLocations_police[divisionSelect_police.value]).forEach(district => { districtSelect_police.innerHTML += `<option value="${district}">${district}</option>`; }); } else { districtSelect_police.disabled = true; upazilaSelect_police.disabled = true; } renderItems_police(); });
                        districtSelect_police.addEventListener('change', () => { upazilaSelect_police.innerHTML = '<option value="">সব থানা</option>'; if (districtSelect_police.value) { upazilaSelect_police.disabled = false; allLocations_police[divisionSelect_police.value][districtSelect_police.value].forEach(upazila => { upazilaSelect_police.innerHTML += `<option value="${upazila}">${upazila}</option>`; }); } else { upazilaSelect_police.disabled = true; } renderItems_police(); });
                        upazilaSelect_police.addEventListener('change', renderItems_police); document.addEventListener('DOMContentLoaded', renderItems_police);
                    }
                })();
            </script>
        <?php elseif ($page == 'brta'): /* ... (BRTA page) ... */ ?>
            <div class="flex justify-between items-center mb-8"><h1 class="text-3xl font-bold text-gray-900">BRTA অফিসসমূহ</h1><a href="index.php?page=home" class="text-blue-600 hover:text-blue-800 font-medium">&larr; ড্যাশবোর্ডে ফিরে যান</a></div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8 p-6 bg-white rounded-lg shadow">
                <div><label for="filter-division-brta" class="block text-sm font-medium text-gray-700 mb-1">বিভাগ</label><select id="filter-division-brta" class="block w-full rounded-md border-gray-300 shadow-sm"><option value="">সব বিভাগ</option></select></div>
                <div><label for="filter-district-brta" class="block text-sm font-medium text-gray-700 mb-1">জেলা</label><select id="filter-district-brta" class="block w-full rounded-md border-gray-300 shadow-sm" disabled><option value="">সব জেলা</option></select></div>
                <div><label for="filter-upazila-brta" class="block text-sm font-medium text-gray-700 mb-1">অফিস</label><select id="filter-upazila-brta" class="block w-full rounded-md border-gray-300 shadow-sm" disabled><option value="">সব অফিস</option></select></div>
            </div>
            <div id="brta-list" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"></div>
            <div id="no-results-brta" class="text-center text-gray-500 py-10 hidden">কোনো অফিস খুঁজে পাওয়া যায়নি।</div>
            <script>
                (function() {
                    const allLocations_brta = <?php echo json_encode($brta_locations); ?>; const allItems_brta = <?php echo json_encode($brta_offices); ?>;
                    const divisionSelect_brta = document.getElementById('filter-division-brta'); const districtSelect_brta = document.getElementById('filter-district-brta'); const upazilaSelect_brta = document.getElementById('filter-upazila-brta');
                    const itemListDiv_brta = document.getElementById('brta-list'); const noResultsDiv_brta = document.getElementById('no-results-brta');
                    function renderStarRatingJS(rating) { let s = ''; for (let i = 0; i < 5; i++) { s += `<svg class="w-5 h-5 ${i < rating ? 'text-yellow-400' : 'text-gray-300'}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>`; } return s; }
                     function renderItems_brta() {
                        const div = divisionSelect_brta.value; const dis = districtSelect_brta.value; const upa = upazilaSelect_brta.value;
                        const filteredItems = allItems_brta.filter(h => (!div || h.division === div) && (!dis || h.district === dis) && (!upa || h.upazila === upa));
                        itemListDiv_brta.innerHTML = ''; noResultsDiv_brta.classList.add('hidden');
                        if (filteredItems.length === 0) { noResultsDiv_brta.classList.remove('hidden'); } else {
                            filteredItems.forEach(h => { itemListDiv_brta.innerHTML += `<a href="index.php?page=office_detail&type=brta&id=${h.id}" class="block bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow"><h4 class="text-lg font-semibold text-blue-700 mb-2">${h.name}</h4><p class="text-sm text-gray-600 mb-4">${h.address}</p><div class="flex items-center justify-between"><div class="flex">${renderStarRatingJS(h.rating)}</div><span class="text-xs bg-gray-100 text-gray-700 px-3 py-1 rounded-full">বিস্তারিত দেখুন</span></div></a>`; });
                        }
                     }
                    if(divisionSelect_brta) { Object.keys(allLocations_brta).forEach(division => { divisionSelect_brta.innerHTML += `<option value="${division}">${division}</option>`; });
                        divisionSelect_brta.addEventListener('change', () => { districtSelect_brta.innerHTML = '<option value="">সব জেলা</option>'; upazilaSelect_brta.innerHTML = '<option value="">সব অফিস</option>'; if (divisionSelect_brta.value) { districtSelect_brta.disabled = false; upazilaSelect_brta.disabled = true; Object.keys(allLocations_brta[divisionSelect_brta.value]).forEach(district => { districtSelect_brta.innerHTML += `<option value="${district}">${district}</option>`; }); } else { districtSelect_brta.disabled = true; upazilaSelect_brta.disabled = true; } renderItems_brta(); });
                        districtSelect_brta.addEventListener('change', () => { upazilaSelect_brta.innerHTML = '<option value="">সব অফিস</option>'; if (districtSelect_brta.value) { upazilaSelect_brta.disabled = false; allLocations_brta[divisionSelect_brta.value][districtSelect_brta.value].forEach(upazila => { upazilaSelect_brta.innerHTML += `<option value="${upazila}">${upazila}</option>`; }); } else { upazilaSelect_brta.disabled = true; } renderItems_brta(); });
                        upazilaSelect_brta.addEventListener('change', renderItems_brta); document.addEventListener('DOMContentLoaded', renderItems_brta);
                    }
                })();
            </script>
        <?php elseif ($page == 'local_govt'): /* ... (Local Govt page) ... */ ?>
             <div class="flex justify-between items-center mb-8"><h1 class="text-3xl font-bold text-gray-900">স্থানীয় সরকার (উপজেলা পরিষদ)</h1><a href="index.php?page=home" class="text-blue-600 hover:text-blue-800 font-medium">&larr; ড্যাশবোর্ডে ফিরে যান</a></div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8 p-6 bg-white rounded-lg shadow">
                <div><label for="filter-division-local" class="block text-sm font-medium text-gray-700 mb-1">বিভাগ</label><select id="filter-division-local" class="block w-full rounded-md border-gray-300 shadow-sm"><option value="">সব বিভাগ</option></select></div>
                <div><label for="filter-district-local" class="block text-sm font-medium text-gray-700 mb-1">জেলা</label><select id="filter-district-local" class="block w-full rounded-md border-gray-300 shadow-sm" disabled><option value="">সব জেলা</option></select></div>
                <div><label for="filter-upazila-local" class="block text-sm font-medium text-gray-700 mb-1">উপজেলা</label><select id="filter-upazila-local" class="block w-full rounded-md border-gray-300 shadow-sm" disabled><option value="">সব উপজেলা</option></select></div>
            </div>
            <div id="local-govt-list" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"></div>
            <div id="no-results-local" class="text-center text-gray-500 py-10 hidden">কোনো উপজেলা পরিষদ খুঁজে পাওয়া যায়নি।</div>
            <script>
                (function() {
                    const allLocations_local = <?php echo json_encode($local_govt_locations); ?>; const allItems_local = <?php echo json_encode($upazila_parishads); ?>;
                    const divisionSelect_local = document.getElementById('filter-division-local'); const districtSelect_local = document.getElementById('filter-district-local'); const upazilaSelect_local = document.getElementById('filter-upazila-local');
                    const itemListDiv_local = document.getElementById('local-govt-list'); const noResultsDiv_local = document.getElementById('no-results-local');
                    function renderStarRatingJS(rating) { let s = ''; for (let i = 0; i < 5; i++) { s += `<svg class="w-5 h-5 ${i < rating ? 'text-yellow-400' : 'text-gray-300'}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>`; } return s; }
                    function renderItems_local() {
                        const div = divisionSelect_local.value; const dis = districtSelect_local.value; const upa = upazilaSelect_local.value;
                        const filteredItems = allItems_local.filter(h => (!div || h.division === div) && (!dis || h.district === dis) && (!upa || h.upazila === upa));
                        itemListDiv_local.innerHTML = ''; noResultsDiv_local.classList.add('hidden');
                        if (filteredItems.length === 0) { noResultsDiv_local.classList.remove('hidden'); } else {
                            filteredItems.forEach(h => { const card = `<a href="index.php?page=office_detail&type=local_govt_upazila&id=${h.id}" class="block bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow"><h4 class="text-lg font-semibold text-blue-700 mb-2">${h.name}</h4><p class="text-sm text-gray-600 mb-4">${h.address}</p><div class="flex items-center justify-between"><div class="flex">${renderStarRatingJS(h.rating)}</div><span class="text-xs bg-gray-100 text-gray-700 px-3 py-1 rounded-full">বিস্তারিত দেখুন</span></div></a>`; itemListDiv_local.innerHTML += card; });
                        }
                    }
                    if(divisionSelect_local) { Object.keys(allLocations_local).forEach(division => { divisionSelect_local.innerHTML += `<option value="${division}">${division}</option>`; });
                        divisionSelect_local.addEventListener('change', () => { districtSelect_local.innerHTML = '<option value="">সব জেলা</option>'; upazilaSelect_local.innerHTML = '<option value="">সব উপজেলা</option>'; if (divisionSelect_local.value) { districtSelect_local.disabled = false; upazilaSelect_local.disabled = true; Object.keys(allLocations_local[divisionSelect_local.value]).forEach(district => { districtSelect_local.innerHTML += `<option value="${district}">${district}</option>`; }); } else { districtSelect_local.disabled = true; upazilaSelect_local.disabled = true; } renderItems_local(); });
                        districtSelect_local.addEventListener('change', () => { upazilaSelect_local.innerHTML = '<option value="">সব উপজেলা</option>'; if (districtSelect_local.value) { upazilaSelect_local.disabled = false; allLocations_local[divisionSelect_local.value][districtSelect_local.value].forEach(upazila => { upazilaSelect_local.innerHTML += `<option value="${upazila}">${upazila}</option>`; }); } else { upazilaSelect_local.disabled = true; } renderItems_local(); });
                        upazilaSelect_local.addEventListener('change', renderItems_local); document.addEventListener('DOMContentLoaded', renderItems_local);
                    }
                })();
            </script>
            
        <?php 
        // -------------------------------------------------
        //  Office Detail Page
        // -------------------------------------------------
        elseif ($page == 'office_detail'): 
            
            $office_type = $_GET['type'] ?? ''; $office_id = (int)($_GET['id'] ?? 0);
            $office = null; $data_source = [];
            if ($office_type == 'police') $data_source = $police_stations;
            elseif ($office_type == 'health') $data_source = $hospitals;
            elseif ($office_type == 'brta') $data_source = $brta_offices;
            elseif ($office_type == 'local_govt_upazila') $data_source = $upazila_parishads;
            elseif ($office_type == 'local_govt_union') $data_source = $union_parishads;
            foreach ($data_source as $item) { if ($item['id'] == $office_id) { $office = $item; break; } }
            
            // --- 🔥 Filter ---
            $office_announcements = [];
            foreach ($announcements as $anc) {
                if ($anc['office_type'] == $office_type && $anc['office_id'] == $office_id) {
                    $office_announcements[] = $anc;
                }
            }
            // --- annoucement  ---

            $office_representatives = [];
            foreach ($employees as $emp) { if ($emp['office_type'] == $office_type && $emp['office_id'] == $office_id) { $office_representatives[] = $emp; } }
            $sub_offices = [];
            if ($office_type == 'local_govt_upazila') {
                foreach ($union_parishads as $union) { if ($union['upazila_id'] == $office_id) { $sub_offices[] = $union; } }
            }
        ?>
            
            <?php if ($office): ?>
                
                <div class="flex justify-between items-center mb-6"><h1 class="text-3xl font-bold text-gray-900"><?php echo htmlspecialchars($office['name']); ?></h1><?php $back_page = ($office_type == 'local_govt_union') ? 'local_govt' : ($office_type == 'local_govt_upazila' ? 'local_govt' : $office_type); ?><a href="index.php?page=<?php echo $back_page; ?>" class="text-blue-600 hover:text-blue-800 font-medium">&larr; ফিরে যান</a></div>
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
                    <div class="lg:col-span-2 space-y-8">
                        <div class="bg-white p-6 rounded-lg shadow-lg">
                            <h3 class="text-xl font-semibold mb-4 text-gray-800 border-b pb-2">এই প্রতিষ্ঠান সম্পর্কে</h3>
                            <p class="text-gray-600 mb-4">এটি একটি ডেমো বিবরণ। এখানে <?php echo htmlspecialchars($office['name']); ?> সম্পর্কে বিস্তারিত তথ্য, তাদের সেবাসমূহ এবং নাগরিকদের জন্য প্রয়োজনীয় তথ্য থাকতে পারে।</p>
                            <ul class="space-y-2 text-sm text-gray-700">
                                <li><b>ঠিকানা:</b> <?php echo htmlspecialchars($office['address']); ?></li>
                                <li><b>যোগাযোগ (ডেমো):</b> ০২-১২৩৪৫৬৭৮</li>
                                <li><b>ইমেইল (ডেমো):</b> info@<?php echo htmlspecialchars(explode('_', $office_type)[0]); ?>.gov.bd</li>
                                <li><b>অফিস সময় (ডেমো):</b> রবিবার - বৃহস্পতিবার, সকাল ৯টা - বিকাল ৫টা</li>
                            </ul>
                        </div>
                        
                        <div class="bg-white p-6 rounded-lg shadow-lg">
                            <h3 class="text-xl font-semibold mb-4 text-gray-800 border-b pb-2">📰 নিউজ ও জরুরি ঘোষণা</h3>
                            <?php if (empty($office_announcements)): ?>
                                <p class="text-gray-500">বর্তমানে কোনো নতুন ঘোষণা নেই।</p>
                            <?php else: ?>
                                <div class="space-y-5">
                                    <?php foreach ($office_announcements as $anc): ?>
                                        <div class="border-b last:border-b-0 pb-4 last:pb-0">
                                            <h4 class="text-lg font-semibold text-gray-900"><?php echo htmlspecialchars($anc['title']); ?></h4>
                                            <p class="text-xs text-gray-500 mb-2">প্রকাশিত: <?php echo htmlspecialchars($anc['date']); ?></p>
                                            <p class="text-sm text-gray-700 leading-relaxed"><?php echo nl2br(htmlspecialchars($anc['content'])); ?></p>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="bg-white p-6 rounded-lg shadow-lg">
                            <h3 class="text-xl font-semibold mb-4 text-gray-800">প্রতিষ্ঠানকে ফিডব্যাক দিন</h3>
                            <?php if (isLoggedIn()): ?>
                                <form id="institution-feedback-form" action="#" method="POST">
                                    <input type="hidden" name="office_id" value="<?php echo $office['id']; ?>"><input type="hidden" name="institution_rating" id="institution-rating-input" value="0">
                                    <div class="mb-4">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">এই প্রতিষ্ঠানকে রেটিং দিন</label>
                                        <div id="star-rating-js" class="star-rating-input flex text-gray-300 text-3xl">
                                            <?php for ($i = 1; $i <= 5; $i++): ?><svg data-value="<?php echo $i; ?>" class="w-8 h-8" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg><?php endfor; ?>
                                        </div>
                                    </div>
                                    <div class="mb-4"><label for="inst_feedback_type" class="block text-sm font-medium text-gray-700 mb-1">ধরণ</label><select id="inst_feedback_type" name="feedback_type" class="block w-full rounded-md border-gray-300 shadow-sm"><option value="feedback">প্রশংসা / মতামত</option><option value="complaint">অভিযোগ</option><option value="suggestion">পরামর্শ</option></select></div>
                                    <div class="mb-4"><label for="inst_feedback" class="block text-sm font-medium text-gray-700 mb-1">বিস্তারিত লিখুন</label><textarea id="inst_feedback" name="feedback" rows="4" class="block w-full rounded-md border-gray-300 shadow-sm" placeholder="প্রতিষ্ঠানের সার্বিক সেবা সম্পর্কে আপনার অভিজ্ঞতা লিখুন..."></textarea></div>
                                    <div class="flex justify-end"><button type="submit" name="submit_inst_feedback" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-blue-700">জমা দিন</button></div>
                                </form>
                            <?php else: ?>
                                <div class="bg-blue-50 border-l-4 border-blue-400 p-6 text-center rounded-lg">
                                    <p class="text-gray-800 font-medium mb-4">এই প্রতিষ্ঠানকে রেটিং বা ফিডব্যাক জানাতে অনুগ্রহ করে লগইন করুন।</p>
                                    <?php $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI']; ?>
                                    <a href="index.php?page=login" class="inline-block bg-blue-600 text-white px-8 py-2 rounded-lg font-medium hover:bg-blue-700">লগইন করুন</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div> 
                    <div class="lg:col-span-1 space-y-8">
                        <div class="bg-white p-6 rounded-lg shadow-lg">
                            <h3 class="text-xl font-semibold mb-4 text-gray-800 border-b pb-2">গুগল ম্যাপ লোকেশন</h3>
                            <div class="map-placeholder h-64 rounded-lg">
                                <div class="map-overlay">
                                    <span class="relative flex h-8 w-8"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span><span class="relative inline-flex rounded-full h-8 w-8 bg-red-500 justify-center items-center"><svg class="w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9.69 18.233c.256.256.67.256.926 0l5.854-5.854a.75.75 0 00-1.06-1.06L10.5 16.168V3.75a.75.75 0 00-1.5 0v12.418L4.096 11.32a.75.75 0 00-1.06 1.06l5.854 5.854z" clip-rule="evenodd" /></svg></span></span>
                                    <p class="text-white font-medium mt-3">লোকেশন লোড হচ্ছে...</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white p-6 rounded-lg shadow-lg">
                            <h3 class="text-xl font-semibold mb-4 text-gray-800 border-b pb-2">সার্বিক রেটিং</h3>
                            <div class="flex items-center space-x-2"><?php echo renderStarRating($office['rating']); ?><span class="text-gray-600 font-medium">(<?php echo number_format($office['rating'], 1); ?>/5)</span></div>
                        </div>
                    </div>
                </div> 

                <div class="mt-12">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6"><?php echo ($office_type == 'local_govt_upazila') ? 'প্রধান জনপ্রতিনিধি ও কর্মকর্তা' : (($office_type == 'local_govt_union') ? 'জনপ্রতিনিধিদের তালিকা' : 'কর্মকর্তাদের তালিকা'); ?></h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <?php if (empty($office_representatives)): ?>
                            <div class="col-span-full text-center text-gray-500 py-10 bg-white rounded-lg shadow">কোনো তথ্য এখনো যোগ করা হয়নি।</div>
                        <?php else: ?>
                            <?php foreach ($office_representatives as $emp): ?>
                                <a href="index.php?page=employee_profile&id=<?php echo $emp['id']; ?>" class="block bg-white p-5 rounded-lg shadow hover:shadow-xl transition-shadow">
                                    <div class="flex items-center space-x-4">
                                        <img src="<?php echo htmlspecialchars($emp['profile_pic']); ?>" alt="<?php echo htmlspecialchars($emp['name']); ?>" class="w-16 h-16 rounded-full border">
                                        <div>
                                            <h4 class="text-lg font-semibold text-blue-700"><?php echo htmlspecialchars($emp['name']); ?></h4>
                                            <p class="text-sm text-gray-600"><?php echo htmlspecialchars($emp['designation']); ?></p>
                                            <p class="text-xs text-gray-500 mt-1">আইডি: <?php echo htmlspecialchars($emp['id']); ?></p>
                                        </div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
                
                <?php if ($office_type == 'local_govt_upazila' && !empty($sub_offices)): ?>
                    <div class="mt-12">
                        <h2 class="text-2xl font-bold text-gray-800 mb-6">এই উপজেলার অন্তর্ভুক্ত ইউনিয়নসমূহ</h2>
                         <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <?php foreach ($sub_offices as $union): ?>
                                <a href="index.php?page=office_detail&type=local_govt_union&id=<?php echo $union['id']; ?>" class="block bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow">
                                    <h4 class="text-lg font-semibold text-blue-700 mb-2"><?php echo htmlspecialchars($union['name']); ?></h4>
                                    <p class="text-sm text-gray-600 mb-4"><?php echo htmlspecialchars($union['address']); ?></p>
                                    <div class="flex items-center justify-between">
                                        <div class="flex"><?php echo renderStarRating($union['rating']); ?></div>
                                        <span class="text-xs bg-gray-100 text-gray-700 px-3 py-1 rounded-full">বিস্তারিত দেখুন</span>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="text-center"><h1 class="text-3xl font-bold text-red-600 mb-4">প্রতিষ্ঠান খুঁজে পাওয়া যায়নি</h1></div>
            <?php endif; ?>


        <?php 
        // -------------------------------------------------
        //  employee Profile Page
        // -------------------------------------------------
        elseif ($page == 'employee_profile'): 
            
            $employee_id = (int)($_GET['id'] ?? 0);
            $employee = null;
            foreach ($employees as $emp) { if ($emp['id'] == $employee_id) { $employee = $emp; break; } }
        ?>
            <?php if ($employee): 
                $avg_rating = ($employee['ratings']['service'] + $employee['ratings']['behavior']) / 2;
                $office = null; $data_source = [];
                if ($employee['office_type'] == 'police') $data_source = $police_stations;
                elseif ($employee['office_type'] == 'health') $data_source = $hospitals;
                elseif ($employee['office_type'] == 'brta') $data_source = $brta_offices;
                elseif ($employee['office_type'] == 'local_govt_upazila') $data_source = $upazila_parishads;
                elseif ($employee['office_type'] == 'local_govt_union') $data_source = $union_parishads;
                foreach ($data_source as $item) { if ($item['id'] == $employee['office_id']) { $office = $item; break; } }
            ?>
                
                <div class="bg-white p-6 md:p-8 rounded-lg shadow-lg max-w-4xl mx-auto">
                    <div class="flex flex-col sm:flex-row items-center sm:space-x-6">
                        <img src="<?php echo htmlspecialchars($employee['profile_pic']); ?>" alt="<?php echo htmlspecialchars($employee['name']); ?>" class="w-32 h-32 rounded-full border-4 border-blue-100">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900 text-center sm:text-left"><?php echo htmlspecialchars($employee['name']); ?></h1>
                            <p class="text-lg text-gray-600 text-center sm:text-left"><?php echo htmlspecialchars($employee['designation']); ?></p>
                            <p class="text-md font-medium text-gray-500 text-center sm:text-left mt-1">
                                <?php echo (strpos($employee['office_type'], 'local_govt') === 0) ? 'প্রতিনিধি আইডি:' : 'কর্মকর্তা আইডি:'; ?>
                                <?php echo htmlspecialchars($employee['id']); ?>
                            </p>
                            <?php if ($office): ?>
                                <p class="text-md text-blue-600 font-medium text-center sm:text-left mt-2">
                                    <a href="index.php?page=office_detail&type=<?php echo $employee['office_type']; ?>&id=<?php echo $office['id']; ?>" class="hover:underline">
                                        <?php echo htmlspecialchars($office['name']); ?>
                                    </a>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="mt-8 border-t pt-6">
                        <h3 class="text-xl font-semibold mb-4 text-gray-800">এভারেজ রেটিং</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-center">
                            <div class="bg-blue-50 p-4 rounded-lg"><div class="text-3xl font-bold text-blue-600"><?php echo number_format($employee['ratings']['service'], 1); ?>/5</div><div class="text-sm font-medium text-gray-600">সেবা (Service)</div></div>
                            <div class="bg-green-50 p-4 rounded-lg"><div class="text-3xl font-bold text-green-600"><?php echo number_format($employee['ratings']['behavior'], 1); ?>/5</div><div class="text-sm font-medium text-gray-600">আচরণ (Behavior)</div></div>
                            <div class="bg-gray-100 p-4 rounded-lg"><div class="text-3xl font-bold text-gray-800"><?php echo number_format($avg_rating, 1); ?>/5</div><div class="text-sm font-medium text-gray-600">গড় রেটিং</div></div>
                        </div>
                    </div>
                    <div class="mt-8 border-t pt-6">
                        <h3 class="text-xl font-semibold mb-4 text-gray-800">ফিডব্যাক বা অভিযোগ জানান</h3>
                        <?php if (isLoggedIn()): ?>
                            <form id="employee-feedback-form" action="#" method="POST">
                                <input type="hidden" name="employee_id" value="<?php echo $employee['id']; ?>">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                    <div><label for="rating_service" class="block text-sm font-medium text-gray-700 mb-1">সেবার জন্য রেটিং (১-৫)</label><input type="number" id="rating_service" name="rating_service" min="1" max="5" class="block w-full rounded-md border-gray-300 shadow-sm" placeholder="4"></div>
                                    <div><label for="rating_behavior" class="block text-sm font-medium text-gray-700 mb-1">আচরণের জন্য রেটিং (১-৫)</label><input type="number" id="rating_behavior" name="rating_behavior" min="1" max="5" class="block w-full rounded-md border-gray-300 shadow-sm" placeholder="5"></div>
                                </div>
                                <div class="mb-4"><label for="feedback_type" class="block text-sm font-medium text-gray-700 mb-1">ধরণ</label><select id="feedback_type" name="feedback_type" class="block w-full rounded-md border-gray-300 shadow-sm"><option value="feedback">ফিডব্যাক (মতামত)</option><option value="complaint">অভিযোগ (Complaint)</option></select></div>
                                <div class="mb-4"><label for="feedback" class="block text-sm font-medium text-gray-700 mb-1">বিস্তারিত লিখুন</label><textarea id="feedback" name="feedback" rows="4" class="block w-full rounded-md border-gray-300 shadow-sm" placeholder="আপনার অভিজ্ঞতা বিস্তারিত লিখুন..."></textarea></div>
                                <div class="flex justify-end space-x-4"><button type="submit" name="submit_feedback" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-blue-700">জমা দিন</button></div>
                            </form>
                        <?php else: ?>
                            <div class="bg-blue-50 border-l-4 border-blue-400 p-6 text-center rounded-lg">
                                <p class="text-gray-800 font-medium mb-4">ফিডব্যাক, রেটিং বা অভিযোগ জানাতে অনুগ্রহ করে লগইন করুন।</p>
                                <?php $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI']; ?>
                                <a href="index.php?page=login" class="inline-block bg-blue-600 text-white px-8 py-2 rounded-lg font-medium hover:bg-blue-700">লগইন করুন</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="text-center"><h1 class="text-3xl font-bold text-red-600 mb-4">কর্মকর্তা খুঁজে পাওয়া যায়নি</h1></div>
            <?php endif; ?>

        <?php 
        // -------------------------------------------------
        //  profile Page
        // -------------------------------------------------
        elseif ($page == 'profile'): 
            // check login
            if (!isLoggedIn()) {
                $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
                header('Location: index.php?page=login');
                exit;
            }
            // demo user details
            $user_details = $demo_users[$_SESSION['user_email']] ?? [];
        ?>
            <h1 class="text-3xl font-bold text-gray-900 mb-8">আমার প্রোফাইল</h1>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-1">
                    <div class="bg-white p-6 rounded-lg shadow-lg space-y-4">
                        <img class="h-24 w-24 rounded-full mx-auto border-4 border-blue-100" src="https://placehold.co/100x100/e0e7ff/3730a3?text=<?php echo substr($_SESSION['user_name'], 0, 1); ?>" alt="User profile">
                        <div class="text-center">
                            <h2 class="text-2xl font-semibold"><?php echo htmlspecialchars($_SESSION['user_name']); ?></h2>
                            <p class="text-sm text-gray-600"><?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
                        </div>
                        <div class="border-t pt-4 space-y-2 text-sm">
                            <p class="flex justify-between">
                                <span class="text-gray-500 font-medium">NID (ডেমো):</span>
                                <span class="text-gray-800"><?php echo htmlspecialchars($user_details['nid'] ?? 'N/A'); ?></span>
                            </p>
                            <p class="flex justify-between">
                                <span class="text-gray-500 font-medium">ঠিকানা (ডেমো):</span>
                                <span class="text-gray-800 text-right"><?php echo htmlspecialchars($user_details['address'] ?? 'N/A'); ?></span>
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="lg:col-span-2">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">আমার সব অভিযোগ</h2>
                    <div class="space-y-6">
                        <?php if (empty($user_complaints)): ?>
                            <div class="bg-white p-6 rounded-lg shadow-lg text-center">
                                <p class="text-gray-600">আপনি এখনো কোনো অভিযোগ জমা দেননি।</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($user_complaints as $complaint): ?>
                                <div class="bg-white p-6 rounded-lg shadow-lg">
                                    <div class="flex justify-between items-center mb-4">
                                        <p class="text-lg font-semibold text-gray-800">অভিযোগ: <?php echo htmlspecialchars($complaint['against']); ?></p>
                                        <span class="text-xs text-white px-2 py-1 rounded-full <?php echo ($complaint['current_status_index'] == 3) ? 'bg-green-500' : 'bg-blue-500'; ?>">
                                            <?php echo htmlspecialchars($complaint_statuses[$complaint['current_status_index']]); ?>
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-500 mb-4">সর্বশেষ আপডেট: <?php echo htmlspecialchars($complaint['last_updated']); ?></p>
                                    
                                    <div class="flex items-center -mx-2">
                                        <?php foreach ($complaint_statuses as $index => $status): 
                                            $is_complete = $index < $complaint['current_status_index'];
                                            $is_current = $index == $complaint['current_status_index'];
                                            $is_final = $index == (count($complaint_statuses) - 1);
                                            
                                            $color = 'bg-gray-300';
                                            if ($is_complete || ($is_current && $is_final)) $color = 'bg-green-500';
                                            if ($is_current && !$is_final) $color = 'bg-blue-500 animate-pulse';
                                        ?>
                                        <div class="flex-1 px-2 text-center">
                                            <div class="w-full h-1.5 <?php echo $color; ?> rounded-full mb-1"></div>
                                            <p class="text-xs <?php echo $is_current ? 'font-bold text-blue-600' : 'text-gray-500'; ?>" style="font-size: 11px; line-height: 1.3;">
                                                <?php echo htmlspecialchars($status); ?>
                                            </p>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        <?php endif; ?>

    </main>
    
    <?php if ($page != 'login' && $page != 'register' && $page != 'biometric'): ?>
        <button id="instant-complaint-button" title="তাৎক্ষণিক অভিযোগ" class="fixed bottom-8 left-8 z-40 w-16 h-16 bg-red-600 text-white rounded-full shadow-lg flex items-center justify-center hover:bg-red-700 transition-colors">
            <svg class="w-8 h-8" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg>
        </button>
    <?php endif; ?>

    <div id="qr-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-75 hidden">
        <div class="bg-white p-8 rounded-lg shadow-xl w-full max-w-sm text-center">
            <h3 class="text-2xl font-semibold text-gray-900 mb-6">QR কোড স্ক্যান করুন</h3>
            <div class="relative w-64 h-64 mx-auto bg-gray-900 rounded-lg overflow-hidden border-4 border-gray-700"><div class="absolute inset-4 border-4 border-dashed border-gray-400 rounded-md opacity-75"></div><div class="absolute top-0 left-0 w-full h-1 bg-red-500 animate-scan-line"></div></div>
            <p class="text-gray-600 mt-6 mb-8">স্ক্যানারের সামনে আপনার QR কোডটি ধরুন। (এটি একটি ডেমো)</p>
            <button id="close-qr-modal" type="button" class="w-full bg-gray-200 text-gray-800 py-3 rounded-lg font-medium hover:bg-gray-300 transition-colors">বন্ধ করুন</button>
        </div>
    </div>
    <div id="face-verify-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-75 hidden">
        <div class="bg-white p-8 rounded-lg shadow-xl w-full max-w-sm text-center">
            <div id="face-scan-state"><h3 class="text-2xl font-semibold text-gray-900 mb-6">মুখমণ্ডল ভেরিফিকেশন</h3><div class="relative w-64 h-64 mx-auto bg-gray-100 rounded-full overflow-hidden border-4 border-gray-200 flex items-center justify-center"><svg class="w-48 h-48 text-blue-500 animate-pulse-face" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A1.5 1.5 0 0118 21.75H6a1.5 1.5 0 01-1.499-1.632z" /></svg></div><p class="text-gray-600 mt-6 mb-8">অনুগ্রহ করে স্থির থাকুন এবং ক্যামেরার দিকে তাকান...</p></div>
            <div id="face-verifying-state" class="hidden"><h3 class="text-2xl font-semibold text-gray-900 mb-6">ভেরিফাই করা হচ্ছে...</h3><div class="flex justify-center items-center h-64"><svg class="animate-spin h-16 w-16 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg></div><p class="text-gray-600 mt-6 mb-8">অনুগ্রহ করে অপেক্ষা করুন।</p></div>
            <div id="face-success-state" class="hidden"><h3 class="text-2xl font-semibold text-green-600 mb-6">ভেরিফিকেশন সফল!</h3><div class="flex justify-center items-center h-64"><svg class="h-24 w-24 text-green-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></div><p class="text-gray-600 mt-6 mb-8">আপনার ফিডব্যাক জমা নেওয়া হচ্ছে।</p></div>
            <button id="close-face-modal" type="button" class="w-full bg-gray-200 text-gray-800 py-3 rounded-lg font-medium hover:bg-gray-300 transition-colors mt-4">বন্ধ করুন</button>
        </div>
    </div>
    <div id="instant-complaint-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-75 hidden">
        <div class="bg-white p-8 rounded-lg shadow-xl w-full max-w-lg text-left">
            <div class="flex justify-between items-center mb-6"><h3 class="text-2xl font-semibold text-gray-900">তাৎক্ষণিক অভিযোগ</h3><button id="close-instant-modal" type="button" class="text-gray-400 hover:text-gray-600 text-3xl">&times;</button></div>
            <?php if (isLoggedIn()): ?>
                <form id="instant-feedback-form" action="#" method="POST">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">ছবি বা ভিডিও যোগ করুন (ডেমো)</label>
                        <div class="flex items-center justify-center w-full h-32 bg-gray-50 border-2 border-dashed border-gray-300 rounded-lg animate-pulse-slow">
                            <div class="text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.174C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.174 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.04l-.821 1.316z" /><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z" /></svg>
                                <p class="mt-2 text-sm text-gray-500">ছবি/ভিডিও আপলোড করতে ক্লিক করুন</p>
                            </div>
                        </div>
                    </div>
                    <div class="mb-6"><label for="instant_feedback" class="block text-sm font-medium text-gray-700 mb-1">অভিযোগের বিস্তারিত</label><textarea id="instant_feedback" name="feedback" rows="5" class="block w-full rounded-md border-gray-300 shadow-sm" placeholder="আপনার অভিযোগ বিস্তারিত লিখুন..." required></textarea></div>
                    <div class="flex justify-end"><button type="submit" name="submit_instant_feedback" class="w-full bg-red-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-red-700">ফেস ভেরিফিকেশন করে জমা দিন</button></div>
                </form>
            <?php else: ?>
                <div class="bg-blue-50 border-l-4 border-blue-400 p-6 text-center rounded-lg">
                    <p class="text-gray-800 font-medium mb-4">তাৎক্ষণিক অভিযোগ জমা দিতে অনুগ্রহ করে লগইন করুন।</p>
                    <?php $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI']; ?>
                    <a href="index.php?page=login" class="inline-block bg-blue-600 text-white px-8 py-2 rounded-lg font-medium hover:bg-blue-700">লগইন করুন</a>
                </div>
            <?php endif; ?>
        </div>
    </div>


    <?php
    // --- global search ---
    if ($page != 'login' && $page != 'register' && $page != 'biometric'):
        $employee_ids = array_column($employees, 'id');
    ?>
        <script>
            (function() {
                const allEmployeeIds_global = <?php echo json_encode($employee_ids); ?>;
                const searchInput_global = document.getElementById('search');
                if (searchInput_global) {
                    searchInput_global.addEventListener('keydown', function(event) {
                        if (event.key === 'Enter') {
                            event.preventDefault(); 
                            const query = searchInput_global.value.trim(); const employeeId = parseInt(query, 10);
                            if (!isNaN(employeeId) && allEmployeeIds_global.includes(employeeId)) {
                                window.location.href = `index.php?page=employee_profile&id=${employeeId}`;
                            } else { alert('দুঃখিত, এই আইডি দিয়ে কোনো কর্মকর্তা বা প্রতিনিধিকে খুঁজে পাওয়া যায়নি।'); }
                        }
                    });
                }
            })();
        </script>
    <?php endif; ?>

    <script>
        // --- QR Modal Script ---
        (function() {
            const qrButton = document.getElementById('qr-scan-button');
            const qrModal = document.getElementById('qr-modal');
            const closeModalButton = document.getElementById('close-qr-modal');
            if (qrButton && qrModal && closeModalButton) {
                qrButton.addEventListener('click', () => { qrModal.classList.remove('hidden'); });
                closeModalButton.addEventListener('click', () => { qrModal.classList.add('hidden'); });
                qrModal.addEventListener('click', (event) => { if (event.target === qrModal) { qrModal.classList.add('hidden'); } });
            }
        })();

        // --- Face Verify Modal Script ---
        (function() {
            const feedbackForms = document.querySelectorAll('form[id$="-feedback-form"]');
            const modal = document.getElementById('face-verify-modal');
            const closeButton = document.getElementById('close-face-modal');
            if (feedbackForms.length > 0 && modal && closeButton) {
                const scanState = document.getElementById('face-scan-state');
                const verifyingState = document.getElementById('face-verifying-state');
                const successState = document.getElementById('face-success-state');
                function resetModal() { scanState.classList.remove('hidden'); verifyingState.classList.add('hidden'); successState.classList.add('hidden'); }
                function closeModal() { modal.classList.add('hidden'); resetModal(); }
                feedbackForms.forEach(form => {
                    form.addEventListener('submit', function(event) {
                        event.preventDefault(); 
                        const instantModal = document.getElementById('instant-complaint-modal');
                        if (instantModal && !instantModal.classList.contains('hidden')) { instantModal.classList.add('hidden'); }
                        modal.classList.remove('hidden');
                        resetModal();
                        setTimeout(() => { scanState.classList.add('hidden'); verifyingState.classList.remove('hidden'); }, 2500);
                        setTimeout(() => { verifyingState.classList.add('hidden'); successState.classList.remove('hidden'); }, 4500);
                        setTimeout(() => {
                            closeModal();
                            alert('আপনার ফিডব্যাক/অভিযোগ সফলভাবে জমা হয়েছে!');
                            form.reset(); 
                            const starWrapper = form.querySelector('#star-rating-js');
                            if(starWrapper) { starWrapper.querySelectorAll('svg').forEach(s => { s.classList.remove('selected'); s.classList.add('text-gray-300'); }); }
                        }, 5500);
                    });
                });
                closeButton.addEventListener('click', closeModal);
                modal.addEventListener('click', (event) => { if (event.target === modal) { closeModal(); } });
            }
        })();
        
        // --- Star Rating Input Script  ---
        (function() {
            const starWrapper = document.getElementById('star-rating-js');
            if (starWrapper) {
                const stars = starWrapper.querySelectorAll('svg');
                const hiddenInput = document.getElementById('institution-rating-input');
                stars.forEach(star => {
                    star.addEventListener('click', () => {
                        const rating = star.dataset.value;
                        hiddenInput.value = rating;
                        stars.forEach(s => { s.classList.toggle('selected', s.dataset.value <= rating); s.classList.toggle('text-gray-300', s.dataset.value > rating); });
                    });
                    star.addEventListener('mouseover', () => {
                        stars.forEach(s => { s.classList.toggle('text-yellow-400', s.dataset.value <= star.dataset.value); s.classList.toggle('text-gray-300', s.dataset.value > star.dataset.value); });
                    });
                });
                starWrapper.addEventListener('mouseleave', () => {
                    const currentRating = hiddenInput.value;
                    stars.forEach(s => { s.classList.toggle('selected', s.dataset.value <= currentRating); s.classList.toggle('text-yellow-400', s.dataset.value <= currentRating); s.classList.toggle('text-gray-300', s.dataset.value > currentRating); });
                });
            }
        })();

        // --- Notification Dropdown Script ---
        (function() {
            const notifyButton = document.getElementById('notification-button');
            const notifyDropdown = document.getElementById('notification-dropdown');
            if (notifyButton && notifyDropdown) {
                notifyButton.addEventListener('click', function(event) {
                    event.stopPropagation();
                    notifyDropdown.classList.toggle('hidden');
                });
                window.addEventListener('click', function(event) {
                    if (notifyDropdown && !notifyDropdown.classList.contains('hidden') && !notifyDropdown.contains(event.target) && event.target !== notifyButton) {
                        notifyDropdown.classList.add('hidden');
                    }
                });
            }
        })();
        
        // --- Instant Complaint Modal Script ---
        (function() {
            const fabButton = document.getElementById('instant-complaint-button');
            const instantModal = document.getElementById('instant-complaint-modal');
            const closeButton = document.getElementById('close-instant-modal');
            if (fabButton && instantModal && closeButton) {
                fabButton.addEventListener('click', () => { instantModal.classList.remove('hidden'); });
                closeButton.addEventListener('click', () => { instantModal.classList.add('hidden'); });
                instantModal.addEventListener('click', (event) => { if (event.target === instantModal) { instantModal.classList.add('hidden'); } });
            }
        })();
    </script>

</body>
</html>