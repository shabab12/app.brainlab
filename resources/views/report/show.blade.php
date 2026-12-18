<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-white">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <script src="{{ mix('js/app.js') }}" defer></script>
</head>

<body dir="rtl" class="bg-gray-50">
<div class="relative py-16 overflow-hidden">
    <div class="hidden lg:block lg:absolute lg:inset-y-0 lg:h-full lg:w-full">
        <div class="relative h-full text-lg max-w-prose mx-auto" aria-hidden="true">
            <svg class="absolute top-12 left-full transform translate-x-32" width="404" height="384" fill="none"
                 viewBox="0 0 404 384">
                <defs>
                    <pattern id="74b3fd99-0a6f-4271-bef2-e80eeafdf357" x="0" y="0" width="20" height="20"
                             patternUnits="userSpaceOnUse">
                        <rect x="0" y="0" width="4" height="4" class="text-gray-200" fill="currentColor"/>
                    </pattern>
                </defs>
                <rect width="404" height="384" fill="url(#74b3fd99-0a6f-4271-bef2-e80eeafdf357)"/>
            </svg>
            <svg class="absolute top-1/2 right-full transform -translate-y-1/2 -translate-x-32" width="404" height="384"
                 fill="none" viewBox="0 0 404 384">
                <defs>
                    <pattern id="f210dbf6-a58d-4871-961e-36d5016a0f49" x="0" y="0" width="20" height="20"
                             patternUnits="userSpaceOnUse">
                        <rect x="0" y="0" width="4" height="4" class="text-gray-200" fill="currentColor"/>
                    </pattern>
                </defs>
                <rect width="404" height="384" fill="url(#f210dbf6-a58d-4871-961e-36d5016a0f49)"/>
            </svg>
            <svg class="absolute bottom-12 left-full transform translate-x-32" width="404" height="384" fill="none"
                 viewBox="0 0 404 384">
                <defs>
                    <pattern id="d3eb07ae-5182-43e6-857d-35c643af9034" x="0" y="0" width="20" height="20"
                             patternUnits="userSpaceOnUse">
                        <rect x="0" y="0" width="4" height="4" class="text-gray-200" fill="currentColor"/>
                    </pattern>
                </defs>
                <rect width="404" height="384" fill="url(#d3eb07ae-5182-43e6-857d-35c643af9034)"/>
            </svg>
        </div>
    </div>
    <div class="relative px-4 sm:px-6 lg:px-8">
        <div class="text-lg max-w-prose mx-auto">
            <h1>
                <span
                    class="block text-base text-center text-indigo-600 font-semibold tracking-wide uppercase">{{__('label.report')}}</span>
                <span
                    class="mt-2 block text-3xl text-center leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">Brain Lab</span>
            </h1>
        </div>

        <!-- This example requires Tailwind CSS v2.0+ -->
        <div class="flex justify-center ">
            <div class="max-w-3xl my-12">
                <div class="mx-8 bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">{{ $quizReport->quiz->name }}</h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">{!! $quizReport->quiz->description !!}.</p>
                </div>
                <div class="border-t border-gray-200 px-4 py-5 sm:p-0">
                    <dl class="sm:divide-y sm:divide-gray-200">
                        <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Full name</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $quizReport->quizSubmission->user->name }}</dd>
                        </div>
                        <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Date</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $quizReport->quizSubmission->created_at->toFormattedDateString() }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
            </div>
        </div>

        @if($quizReport->domain_report_id && !is_null($quizReport->domainReport->report_json))
            @foreach(json_decode($quizReport->domainReport->report_json) as $report)
                <div class="mt-6 prose prose-indigo prose-lg text-gray-500 mx-auto bg-white rounded-lg p-0 shadow">
                    <h2 class="bg-indigo-500 text-white font-bold p-4 rounded-t-lg">{{$report->attributes->title}}</h2>
                    <div class="p-4">
                        <p>{!! $report->attributes->report!!}</p>
                    </div>
                </div>
            @endforeach
        @endif
        @if($quizReport->symbol_report_id && !is_null($quizReport->symbolReport->report_json))
            @foreach(json_decode($quizReport->symbolReport->report_json) as $report)
                <div class="mt-6 prose prose-indigo prose-lg text-gray-500 mx-auto bg-white rounded-lg p-0 shadow">
                    <h2 class="bg-indigo-500 text-white font-bold p-4 rounded-t-lg">{{$report->attributes->title}}</h2>
                    <div class="p-4">
                        <p>{!! $report->attributes->report!!}</p>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</div>
</body>
</html>
