@extends('layouts.app')

@section('title', 'Franchise Inquiries – Truffle Ice Cream')

@section('content')
    <section class="bg-[#C5C5C5] py-12 px-4 sm:px-8 min-h-[60vh]">
        <div class="max-w-[1260px] mx-auto">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-3xl md:text-[40px] font-bold uppercase text-[#0A303A]">
                        Franchise Applications
                    </h1>
                    <p class="text-sm text-[#333333] mt-1">
                        Total submissions: {{ $inquiries->count() }}
                    </p>
                </div>
                <a href="{{ route('home') }}"
                   class="inline-block bg-[#E74C25] hover:bg-[#0A303A] text-white text-sm font-medium px-5 py-2.5 transition-colors self-start sm:self-auto">
                    &larr; Back to Website
                </a>
            </div>

            @if ($inquiries->isEmpty())
                <div class="bg-white p-8 text-center text-[#333333] rounded-sm shadow-sm">
                    No franchise inquiries have been submitted yet.
                </div>
            @else
                <div class="bg-white rounded-sm shadow-sm overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#333333] text-white text-sm uppercase tracking-wider">
                                <th class="py-3.5 px-4">#</th>
                                <th class="py-3.5 px-4">Name</th>
                                <th class="py-3.5 px-4">Email</th>
                                <th class="py-3.5 px-4">Message</th>
                                <th class="py-3.5 px-4">Submitted At</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-200 text-sm text-[#333333]">
                            @foreach ($inquiries as $inquiry)
                                <tr class="hover:bg-neutral-50">
                                    <td class="py-3.5 px-4 font-semibold">{{ $inquiry->id }}</td>
                                    <td class="py-3.5 px-4">{{ $inquiry->name ?: '—' }}</td>
                                    <td class="py-3.5 px-4">
                                        <a href="mailto:{{ $inquiry->email }}" class="text-[#007564] hover:underline">
                                            {{ $inquiry->email }}
                                        </a>
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-pre-line max-w-md">{{ $inquiry->message ?: '—' }}</td>
                                    <td class="py-3.5 px-4 whitespace-nowrap text-neutral-600">
                                        {{ $inquiry->created_at->format('d M Y, h:i A') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>
@endsection
