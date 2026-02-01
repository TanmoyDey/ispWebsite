// মোবাইল মেনু এখন header এ চেকবক্স + CSS দিয়ে চলে (ট্যাপে স্ক্রল হয় না)

// Calculator Logic Data
const devices = [
    { id: 'm', l: 'মোবাইলের সংখ্যা', i: 'M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z' },
    { id: 'l', l: 'ল্যাপটপের সংখ্যা', i: 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z' },
    { id: 't', l: 'স্মার্ট টিভির সংখ্যা', i: 'M7 4h10a2 2 0 012 2v8a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2zm0 12v2m10-2v2m-10 0h10' },
    { id: 'r', l: 'রাউটারের সংখ্যা', i: 'M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071a10 10 0 0114.142 0M2.929 7.929a15 15 0 0121.212 0' },
    { id: 'p', l: 'ডেস্কটপের সংখ্যা', i: 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z' },

    { id: 'o', l: 'অন্যান্য ডিভাইস', i: 'M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z' }
    
];

// Generate Calculator Grid
const grid = document.getElementById('calc-grid');
if (grid) {
    devices.forEach(d => {
        grid.innerHTML += `
            <div class="bg-[#f3f4f6] rounded-2xl p-4 flex items-center h-24 border border-transparent hover:border-purple-200 transition">
                <div class="bg-white w-16 h-16 rounded-xl flex items-center justify-center shadow-sm">
                    <svg class="w-8 h-8 text-[#6d28d9]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="${d.i}"></path>
                    </svg>
                </div>
                <div class="flex-1 px-4">
                    <p class="text-gray-500 text-xs font-semibold">${d.l}</p>
                    <div class="flex items-center justify-between border-b border-gray-300 mt-1">
                        <button onclick="updateCount('${d.id}',-1)" class="text-purple-600 font-bold text-2xl">−</button>
                        <span id="${d.id}-v" class="text-gray-700 font-bold">0</span>
                        <button onclick="updateCount('${d.id}',1)" class="text-purple-600 font-bold text-2xl">+</button>
                    </div>
                </div>
            </div>`;
    });
}

// Function to update device counts
function updateCount(id, n) {
    const element = document.getElementById(id + '-v');
    let currentValue = parseInt(element.innerText);
    element.innerText = Math.max(0, currentValue + n);
}

// Final Calculation Logic
function calculateSpeed() {
    let totalDevices = 0;
    devices.forEach(d => {
        totalDevices += parseInt(document.getElementById(d.id + '-v').innerText);
    });

    const resultBox = document.getElementById('result-box');
    const resultText = document.getElementById('result-text');

    if (totalDevices === 0) {
        alert("অনুগ্রহ করে অন্তত একটি ডিভাইস নির্বাচন করুন");
        return;
    }

    resultBox.classList.remove('hidden');
    if (totalDevices <= 3) {
        resultText.innerText = "আপনার জন্য ১০ Mbps প্যাকেজটি উপযুক্ত।";
    } else if (totalDevices <= 6) {
        resultText.innerText = "আপনার জন্য ২০ Mbps প্যাকেজটি উপযুক্ত।";
    } else {
        resultText.innerText = "আপনার নিরবিচ্ছিন্ন সেবার জন্য ৩০+ Mbps প্রয়োজন।";
    }
}