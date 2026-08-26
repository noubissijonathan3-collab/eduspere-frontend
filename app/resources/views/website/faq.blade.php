@extends('layouts.website')

@section('title', 'FAQ - EduSphere')

@section('content')
<section class="bg-gradient-to-br from-blue-600 to-indigo-800 py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl sm:text-5xl font-bold text-white">Frequently Asked Questions</h1>
        <p class="mt-4 text-xl text-blue-100">Find answers to common questions about EduSphere.</p>
    </div>
</section>

<section class="py-16 lg:py-24 bg-white">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="space-y-4">
            @php
                $faqs = [
                    ['q' => 'What is EduSphere?', 'a' => 'EduSphere is a cloud-based school management platform that helps educational institutions manage their academic, administrative, financial, and operational activities through a single integrated web application. It is designed for schools of all sizes, from nursery schools to universities.'],
                    ['q' => 'Which types of schools can use EduSphere?', 'a' => 'EduSphere supports a wide range of educational institutions including nursery schools, primary schools, secondary schools, high schools, colleges, universities, vocational training centres, and international schools. The platform is configurable to match different educational systems and curriculum structures.'],
                    ['q' => 'How secure is my school data?', 'a' => 'Security is a top priority for EduSphere. We implement enterprise-grade security measures including encrypted communication (HTTPS), password hashing, role-based access control, strict tenant isolation between schools, audit logging, and regular security backups. Your data is stored in secure data centres with multiple layers of protection.'],
                    ['q' => 'Can I customise report cards?', 'a' => 'Yes. EduSphere allows schools to fully customise their report cards. You can configure layouts, school colours, logos, grading scales, subject arrangements, signature fields, teacher comments, principal remarks, and ranking display options to match your school branding and academic policies.'],
                    ['q' => 'Can I import existing student records?', 'a' => 'Yes, EduSphere supports importing student records from external sources. Our system includes data import tools that allow you to migrate existing student information, class lists, and historical records into the platform, making the transition from your current system smooth and efficient.'],
                    ['q' => 'Does EduSphere support multiple campuses?', 'a' => 'Yes. Our Enterprise plan includes multi-campus support, allowing institutions with multiple branches or campuses to manage all locations from a single EduSphere account while maintaining appropriate data separation and central oversight.'],
                    ['q' => 'Is there a free trial?', 'a' => 'Yes, all EduSphere plans include a 14-day free trial with full access to all features. No credit card is required to start your trial. You can explore the platform, configure your school, and evaluate whether EduSphere meets your needs before committing to a subscription.'],
                    ['q' => 'How long does setup take?', 'a' => 'Basic setup including school profile, class structure, subject configuration, and user creation can be completed within a few hours. For schools with complex academic structures or large amounts of data, the full onboarding process may take a few days. Our setup wizard guides you through each step.'],
                    ['q' => 'What happens after I register?', 'a' => 'After registration, your school account is created in a pending state. The EduSphere Super Administrator reviews your application and approves it. Once approved, you will receive a confirmation email, and you can log in to begin configuring your school environment through our guided setup wizard.'],
                    ['q' => 'Can we upgrade our subscription later?', 'a' => 'Absolutely. You can upgrade your subscription plan at any time. When you upgrade, all your data and configurations are preserved, and you immediately gain access to the additional features and capacity included in the new plan. There are no long-term contracts, and you can change your plan as your school grows.']
                ];
            @endphp

            @foreach ($faqs as $faq)
                <div class="border border-gray-200 rounded-xl overflow-hidden">
                    <button class="faq-toggle w-full flex items-center justify-between px-6 py-4 text-left hover:bg-gray-50 transition" onclick="toggleFaq(this)">
                        <span class="font-medium text-gray-900 pr-4">{{ $faq['q'] }}</span>
                        <svg class="w-5 h-5 text-gray-500 flex-shrink-0 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div class="faq-answer hidden px-6 pb-4">
                        <p class="text-gray-600 leading-relaxed">{{ $faq['a'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<script>
    function toggleFaq(button) {
        var answer = button.nextElementSibling;
        var icon = button.querySelector('svg');
        answer.classList.toggle('hidden');
        icon.classList.toggle('rotate-180');
    }
</script>
@endsection
