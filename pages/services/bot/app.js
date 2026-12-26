
        // قاعدة بيانات طبية متقدمة
        const advancedMedicalDB = {
            // فهم اللغة الطبيعية
            naturalLanguage: {
                timePatterns: {
                    'من ساعة': 1, 'من ساعتين': 2, 'من ثلاث ساعات': 3,
                    'من يوم': 24, 'من يومين': 48, 'من ثلاث أيام': 72,
                    'من أسبوع': 168, 'من أسبوعين': 336,
                    'من شهر': 720, 'من شهور': 2160
                },
                severityPatterns: {
                    'خفيف': 1, 'بسيط': 1, 'عادي': 2,
                    'متوسط': 3, 'شديد': 4, 'قاسي': 4,
                    'لا يحتمل': 5, 'مبرح': 5
                },
                locationPatterns: {
                    'رأس': 'الرأس', 'دماغ': 'الرأس', 'جبهة': 'الجبهة',
                    'بطن': 'البطن', 'معدة': 'البطن', 'بطني': 'البطن',
                    'صدر': 'الصدر', 'قلب': 'الصدر', 'رئة': 'الصدر',
                    'ظهر': 'الظهر', 'عمود فقري': 'الظهر',
                    'ذراع': 'الأطراف', 'يد': 'الأطراف', 'رجل': 'الأطراف', 'ساق': 'الأطراف'
                }
            },

            // تشخيصات متقدمة
            conditions: {
                'صداع نصفي': {
                    symptoms: ['صداع', 'غثيان', 'حساسية ضوء', 'دوخة'],
                    triggers: ['توتر', 'إجهاد', 'أضواء', 'ضوضاء'],
                    diagnosis: 'صداع نصفي (شقيقة)',
                    severity: 4,
                    firstAid: [
                        'الراحة في غرفة مظلمة هادئة',
                        'كمادات باردة على الجبهة',
                        'تجنب الأصوات العالية والضوء الساطع',
                        'شرب الماء بانتظام'
                    ],
                    medications: ['باراسيتامول', 'ايبوبروفين', 'أدوية الصداع النصفي الموصوفة'],
                    emergency: false,
                    warningSigns: ['صداع مفاجئ شديد', 'ضعف في الرؤية', 'خدر في الوجه', 'صعوبة في الكلام']
                },
                'إنفلونزا': {
                    symptoms: ['حرارة', 'آلام عضلات', 'تعب', 'صداع', 'سعال'],
                    diagnosis: 'إنفلونزا فيروسية',
                    severity: 3,
                    firstAid: [
                        'الراحة التامة في المنزل',
                        'شرب سوائل دافئة مثل الزنجبيل والليمون',
                        'استخدام خافضات الحرارة',
                        'التهوية الجيدة للغرفة'
                    ],
                    medications: ['أوسيلتاميفير', 'باراسيتامول', 'مضادات الاحتقان'],
                    emergency: false,
                    warningSigns: ['ضيق تنفس', 'حرارة فوق 39°', 'ألم صدر', 'ازرقاق الشفاه']
                },
                'تسمم غذائي': {
                    symptoms: ['غثيان', 'قيء', 'إسهال', 'ألم بطن', 'حرارة'],
                    diagnosis: 'تسمم غذائي حاد',
                    severity: 3,
                    firstAid: [
                        'وقف تناول الطعام',
                        'شرب محلول معالجة الجفاف',
                        'الراحة التامة',
                        'تجنب منتجات الألبان'
                    ],
                    medications: ['مضادات القيء', 'محاليل الجفاف', 'مضادات حيوية إذا لزم'],
                    emergency: true,
                    warningSigns: ['جفاف شديد', 'قيء دموي', 'إسهال دموي', 'هبوط ضغط']
                },
                'نوبة قلبية': {
                    symptoms: ['ألم صدر', 'ضيق تنفس', 'عرق بارد', 'دوخة', 'غثيان'],
                    diagnosis: 'احتشاء عضلة قلبية مشتبه',
                    severity: 5,
                    firstAid: [
                        'الجلوس فوراً وعدم الحركة',
                        'طلب الإسعاف فوراً (123)',
                        'مضغ أسبرين إذا متوفر',
                        'تهوية المكان'
                    ],
                    medications: ['نيتروجليسرين', 'أسبرين', 'مميعات الدم'],
                    emergency: true,
                    warningSigns: ['ألم صدر ينتشر للذراع', 'عرق بارد', 'غثيان شديد', 'ضعف مفاجئ']
                }
            },

            // إسعافات أولية متقدمة
            firstAidProcedures: {
                'حرارة عالية': [
                    'خلع الملابس الزائدة',
                    'كمادات ماء فاتر (ليس بارد)',
                    'شرب سوائل باردة',
                    'استخدام خافض حرارة',
                    'مراقبة الحرارة كل ساعتين'
                ],
                'جفاف': [
                    'شرب محلول معالجة الجفاف',
                    'شرب الماء بكميات صغيرة متكررة',
                    'تجنب المشروبات السكرية',
                    'الراحة في مكان بارد',
                    'مراقبة لون البول'
                ],
                'ألم بطن': [
                    'التوقف عن الطعام',
                    'شرب ماء دافئ',
                    'الراحة في وضع مريح',
                    'تجنب المسكنات القوية',
                    'مراقبة الألم'
                ],
                'ضيق تنفس': [
                    'الجلوس في وضع مريح',
                    'تهوية المكان',
                    'الهدوء وعدم الذعر',
                    'تنفس بطيء وعميق',
                    'طلب المساعدة إذا استمر'
                ]
            }
        };

        // العناصر الرئيسية
        const symptomsInput = document.getElementById('symptomsInput');
        const voiceBtn = document.getElementById('voiceBtn');
        const analyzeBtn = document.getElementById('analyzeBtn');
        const clearBtn = document.getElementById('clearBtn');
        const resultsSection = document.getElementById('resultsSection');
        const loadingSpinner = document.getElementById('loadingSpinner');
        const emergencyAlert = document.getElementById('emergencyAlert');

        // التعرف على الصوت
        let recognition = null;
        if ('webkitSpeechRecognition' in window) {
            recognition = new webkitSpeechRecognition();
            recognition.continuous = false;
            recognition.interimResults = false;
            recognition.lang = 'ar-SA';

            recognition.onstart = function() {
                voiceBtn.classList.add('listening');
                voiceBtn.innerHTML = '<i class="fas fa-stop"></i>';
            };

            recognition.onresult = function(event) {
                const transcript = event.results[0][0].transcript;
                symptomsInput.value = transcript;
                voiceBtn.classList.remove('listening');
                voiceBtn.innerHTML = '<i class="fas fa-microphone"></i>';
            };

            recognition.onerror = function() {
                voiceBtn.classList.remove('listening');
                voiceBtn.innerHTML = '<i class="fas fa-microphone"></i>';
            };

            recognition.onend = function() {
                voiceBtn.classList.remove('listening');
                voiceBtn.innerHTML = '<i class="fas fa-microphone"></i>';
            };
        } else {
            voiceBtn.style.display = 'none';
        }

        // الأحداث
        voiceBtn.addEventListener('click', function() {
            if (recognition) {
                if (voiceBtn.classList.contains('listening')) {
                    recognition.stop();
                } else {
                    recognition.start();
                }
            }
        });

        clearBtn.addEventListener('click', function() {
            symptomsInput.value = '';
            resultsSection.style.display = 'none';
            emergencyAlert.style.display = 'none';
        });

        analyzeBtn.addEventListener('click', analyzeSymptoms);

        // الأمثلة القابلة للنقر
        document.querySelectorAll('.clickable-example').forEach(card => {
            card.addEventListener('click', function() {
                symptomsInput.value = this.querySelector('small').textContent;
            });
        });

        // وظيفة التحليل المتقدم
        function analyzeSymptoms() {
            const symptomsText = symptomsInput.value.trim();
            
            if (!symptomsText) {
                alert('يرجى وصف الأعراض التي تشعر بها');
                return;
            }

            loadingSpinner.style.display = 'block';
            resultsSection.style.display = 'none';
            emergencyAlert.style.display = 'none';

            setTimeout(() => {
                loadingSpinner.style.display = 'none';
                displayAdvancedResults(symptomsText);
            }, 2500);
        }

        // تحليل اللغة الطبيعية المتقدم
        function advancedNaturalLanguageProcessing(text) {
            const analysis = {
                symptoms: [],
                duration: 'غير محدد',
                severity: 'متوسط',
                location: 'غير محدد',
                triggers: [],
                timing: 'غير محدد'
            };

            // تحليل المدة
            for (const [pattern, hours] of Object.entries(advancedMedicalDB.naturalLanguage.timePatterns)) {
                if (text.includes(pattern)) {
                    analysis.duration = `${hours} ساعة`;
                    break;
                }
            }

            // تحليل الشدة
            for (const [pattern, level] of Object.entries(advancedMedicalDB.naturalLanguage.severityPatterns)) {
                if (text.includes(pattern)) {
                    analysis.severity = level >= 4 ? 'شديد' : level >= 3 ? 'متوسط' : 'خفيف';
                    break;
                }
            }

            // تحليل الموقع
            for (const [pattern, location] of Object.entries(advancedMedicalDB.naturalLanguage.locationPatterns)) {
                if (text.includes(pattern)) {
                    analysis.location = location;
                    break;
                }
            }

            // كشف الأعراض الرئيسية
            const symptomKeywords = {
                'صداع': 'صداع', 'رأس': 'صداع', 'دماغ': 'صداع',
                'حرارة': 'حرارة', 'سخونة': 'حرارة', 'حمى': 'حرارة',
                'غثيان': 'غثيان', 'قيء': 'غثيان', 'ترجيع': 'غثيان',
                'دوخة': 'دوخة', 'دوار': 'دوخة', 'دائخ': 'دوخة',
                'تعب': 'تعب', 'إرهاق': 'تعب', 'خمول': 'تعب',
                'سعال': 'سعال', 'كحة': 'سعال',
                'ضيق تنفس': 'ضيق تنفس', 'اختناق': 'ضيق تنفس',
                'ألم بطن': 'ألم بطن', 'مغص': 'ألم بطن', 'بطني': 'ألم بطن',
                'إسهال': 'إسهال', 'براز': 'إسهال'
            };

            for (const [keyword, symptom] of Object.entries(symptomKeywords)) {
                if (text.includes(keyword) && !analysis.symptoms.includes(symptom)) {
                    analysis.symptoms.push(symptom);
                }
            }

            return analysis;
        }

        // التشخيص المتقدم
        function advancedDiagnosis(nlpAnalysis) {
            let bestMatch = null;
            let highestScore = 0;

            for (const [condition, data] of Object.entries(advancedMedicalDB.conditions)) {
                let score = 0;
                
                // مطابقة الأعراض
                data.symptoms.forEach(symptom => {
                    if (nlpAnalysis.symptoms.includes(symptom)) {
                        score += 2;
                    }
                });

                // اعتبار الشدة
                if (data.severity >= 4 && nlpAnalysis.severity === 'شديد') {
                    score += 3;
                }

                if (score > highestScore) {
                    highestScore = score;
                    bestMatch = data;
                }
            }

            return bestMatch || {
                diagnosis: 'حالة تحتاج إلى تقييم طبي',
                severity: 2,
                firstAid: ['الراحة', 'شرب السوائل', 'مراقبة الأعراض'],
                medications: ['يحددها الطبيب بعد الفحص'],
                emergency: false,
                warningSigns: ['تفاقم الأعراض', 'ظهور أعراض جديدة']
            };
        }

        // عرض النتائج المتقدمة
        function displayAdvancedResults(text) {
            const nlpAnalysis = advancedNaturalLanguageProcessing(text);
            const diagnosis = advancedDiagnosis(nlpAnalysis);

            // عرض تحليل الأعراض
            document.getElementById('symptomsAnalysis').innerHTML = `
                <div class="row">
                    <div class="col-md-6">
                        <strong>الأعراض المكتشفة:</strong>
                        <div>${nlpAnalysis.symptoms.map(s => `<span class="badge bg-primary me-1">${s}</span>`).join('')}</div>
                    </div>
                    <div class="col-md-6">
                        <strong>مدة الأعراض:</strong> ${nlpAnalysis.duration}<br>
                        <strong>شدة الأعراض:</strong> 
                        <span class="badge ${nlpAnalysis.severity === 'شديد' ? 'bg-danger' : nlpAnalysis.severity === 'متوسط' ? 'bg-warning' : 'bg-success'}">
                            ${nlpAnalysis.severity}
                        </span><br>
                        <strong>موقع الألم:</strong> ${nlpAnalysis.location}
                    </div>
                </div>
            `;

            // عرض التشخيص
            document.getElementById('diagnosisText').innerHTML = `
                <h6 class="text-${diagnosis.emergency ? 'danger' : 'primary'}">
                    <i class="fas fa-${diagnosis.emergency ? 'exclamation-triangle' : 'stethoscope'} me-2"></i>
                    ${diagnosis.diagnosis}
                </h6>
                <p class="mb-0 mt-2">${diagnosis.emergency ? 
                    '🆘 هذه حالة طارئة تحتاج إلى تدخل طبي فوري' : 
                    '✅ هذه حالة يمكن التعامل معها مع المتابعة الطبية'}</p>
            `;

            // عرض الإسعافات الأولية
            const firstAidHTML = diagnosis.firstAid.map((aid, index) => `
                <div class="first-aid-card">
                    <strong>خطوة ${index + 1}:</strong> ${aid}
                </div>
            `).join('');
            document.getElementById('firstAidText').innerHTML = firstAidHTML;

            // خطة العمل
            const timelineHTML = `
                <div class="timeline-item">
                    <strong>الآن:</strong> ${diagnosis.firstAid[0]}
                </div>
                <div class="timeline-item">
                    <strong>خلال 30 دقيقة:</strong> ${diagnosis.firstAid[1] || 'مراقبة تحسن الأعراض'}
                </div>
                <div class="timeline-item">
                    <strong>خلال ساعتين:</strong> ${diagnosis.emergency ? 'يجب أن تكون في الطوارئ' : 'تقييم الحالة مرة أخرى'}
                </div>
                <div class="timeline-item">
                    <strong>خلال 24 ساعة:</strong> ${diagnosis.emergency ? 'متابعة في المستشفى' : 'مراجعة الطبيب إذا استمرت الأعراض'}
                </div>
            `;
            document.getElementById('actionTimeline').innerHTML = timelineHTML;

            // الأدوية
            document.getElementById('medicationsText').innerHTML = `
                <div class="alert alert-info">
                    <i class="fas fa-pills me-2"></i>
                    <strong>يجب استشارة الطبيب قبل استخدام أي دواء:</strong>
                    <div class="mt-2">${diagnosis.medications.map(med => `<span class="badge bg-info me-1">${med}</span>`).join('')}</div>
                </div>
            `;

            // علامات الخطر
            document.getElementById('warningSigns').innerHTML = `
                ${diagnosis.warningSigns.map(sign => `
                    <div class="alert alert-danger mb-2">
                        <i class="fas fa-exclamation-circle me-2"></i>${sign}
                    </div>
                `).join('')}
            `;

            // التنبيهات الطارئة
            if (diagnosis.emergency) {
                emergencyAlert.style.display = 'block';
                document.getElementById('emergencyTitle').textContent = 'حالة طارئة!';
                document.getElementById('emergencyMessage').textContent = diagnosis.diagnosis;
                document.getElementById('emergencyAction').textContent = 'اتصل بالإسعاف فوراً على 123 أو توجه لأقرب مستشفى';
            }

            resultsSection.style.display = 'block';
        }

        // Enter للتحليل
        symptomsInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                analyzeSymptoms();
            }
        });
    