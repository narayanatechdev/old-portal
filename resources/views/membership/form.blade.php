 {{-- @extends('layouts.afterlogin')
@section('content')

    {{-- <div class="min-h-screen py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-[#143f60] to-[#1a5a80] px-6 sm:px-8 py-8">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold text-white">IAAM Membership</h1>
                            <p class="text-white text-opacity-80">International Association of Advanced Materials</p>
                        </div>
                    </div>

                    <div class="mt-6 flex gap-2 overflow-x-auto pb-2" id="progressIndicator">
                        @for ($i = 1; $i <= 8; $i++)
                            <div class="flex items-center gap-2 flex-shrink-0">
                                <div class="w-8 h-8 rounded-full bg-white bg-opacity-30 flex items-center justify-center text-white text-sm font-semibold step-indicator" data-step="{{ $i }}">
                                    {{ $i }}
                                </div>
                                @if ($i < 8)
                                    <div class="w-8 h-0.5 bg-white bg-opacity-30"></div>
                                @endif
                            </div>
                        @endfor
                    </div>
                </div>

                <form id="membershipForm" action="{{ route('membership.store') }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8">
                    @csrf

                    <div id="section1" class="step-section">
                        <div class="mb-8">
                            <h2 class="text-2xl font-bold text-[#143f60] mb-2 flex items-center gap-2">
                                <span class="bg-[#143f60] text-white w-8 h-8 rounded-full flex items-center justify-center text-sm">1</span>
                                Membership Type Selection
                            </h2>
                            <p class="text-gray-600 ml-10">Choose your membership category</p>
                        </div>

                        <div class="space-y-3">
                            <label class="flex items-start p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-[#143f60] hover:bg-blue-50 transition-all membership-type-option" data-type="individual">
                                <input type="radio" name="membership_type" value="individual" class="mt-1 w-5 h-5 text-[#143f60]" required>
                                <div class="ml-4 flex-1">
                                    <p class="font-semibold text-gray-900">Individual Membership</p>
                                    <p class="text-sm text-gray-600">For researchers, professors, and professionals</p>
                                </div>
                            </label>

                            <label class="flex items-start p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-[#143f60] hover:bg-blue-50 transition-all membership-type-option" data-type="fellow">
                                <input type="radio" name="membership_type" value="fellow" class="mt-1 w-5 h-5 text-[#143f60]" required>
                                <div class="ml-4 flex-1">
                                    <div class="flex items-center gap-2">
                                        <p class="font-semibold text-gray-900">Fellow/Honors (FIAAM/DFIAAM)</p>
                                        <span class="px-2 py-1 bg-amber-100 text-amber-800 text-xs font-semibold rounded">Nomination Required</span>
                                    </div>
                                    <p class="text-sm text-gray-600">By invitation for distinguished contributions to materials science</p>
                                </div>
                            </label>

                            <label class="flex items-start p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-[#143f60] hover:bg-blue-50 transition-all membership-type-option" data-type="institutional">
                                <input type="radio" name="membership_type" value="institutional" class="mt-1 w-5 h-5 text-[#143f60]" required>
                                <div class="ml-4 flex-1">
                                    <p class="font-semibold text-gray-900">Institutional Membership</p>
                                    <p class="text-sm text-gray-600">For universities, research institutes, and organizations</p>
                                </div>
                            </label>
                        </div>

                        <div id="institutionTypeDiv" class="mt-6 hidden">
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Institution Type</label>
                            <select name="institution_type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#143f60] focus:border-transparent">
                                <option value="">Select institution type</option>
                                <option value="university">University</option>
                                <option value="research_institute">Research Institute</option>
                                <option value="government">Government Agency</option>
                                <option value="industry">Industry / Corporate</option>
                                <option value="non_profit">Non-Profit Organization</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <button type="button" class="mt-8 w-full bg-[#143f60] text-white py-3 rounded-lg font-semibold hover:bg-[#0f2d45] transition-colors next-step">Next Step</button>
                    </div>

                    <div id="section2" class="step-section hidden">
                        <div class="mb-8">
                            <h2 class="text-2xl font-bold text-[#143f60] mb-2 flex items-center gap-2">
                                <span class="bg-[#143f60] text-white w-8 h-8 rounded-full flex items-center justify-center text-sm">2</span>
                                Applicant Information
                            </h2>
                            <p class="text-gray-600 ml-10">Your personal and institutional details</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">First Name <span class="text-red-500">*</span></label>
                                <input type="text" name="first_name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#143f60] focus:border-transparent">
                                @error('first_name')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Last Name <span class="text-red-500">*</span></label>
                                <input type="text" name="last_name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#143f60] focus:border-transparent">
                                @error('last_name')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Email <span class="text-red-500">*</span></label>
                                <input type="email" name="email" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#143f60] focus:border-transparent">
                                @error('email')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Phone</label>
                                <input type="tel" name="phone" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#143f60] focus:border-transparent">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Institution Name</label>
                                <input type="text" name="institution_name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#143f60] focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Department</label>
                                <input type="text" name="department" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#143f60] focus:border-transparent">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Job Title</label>
                                <input type="text" name="job_title" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#143f60] focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Country</label>
                                <input type="text" name="country" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#143f60] focus:border-transparent">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">City</label>
                            <input type="text" name="city" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#143f60] focus:border-transparent">
                        </div>

                        <div class="flex gap-3 mt-8">
                            <button type="button" class="flex-1 bg-gray-200 text-gray-800 py-3 rounded-lg font-semibold hover:bg-gray-300 transition-colors prev-step">Back</button>
                            <button type="button" class="flex-1 bg-[#143f60] text-white py-3 rounded-lg font-semibold hover:bg-[#0f2d45] transition-colors next-step">Next Step</button>
                        </div>
                    </div>

                    <div id="section3" class="step-section hidden">
                        <div class="mb-8">
                            <h2 class="text-2xl font-bold text-[#143f60] mb-2 flex items-center gap-2">
                                <span class="bg-[#143f60] text-white w-8 h-8 rounded-full flex items-center justify-center text-sm">3</span>
                                Academic & Professional Background
                            </h2>
                            <p class="text-gray-600 ml-10">Your qualifications and expertise</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Highest Qualification</label>
                                <select name="highest_qualification" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#143f60] focus:border-transparent">
                                    <option value="">Select qualification</option>
                                    <option value="bachelor">Bachelor's Degree</option>
                                    <option value="master">Master's Degree</option>
                                    <option value="phd">Ph.D.</option>
                                    <option value="postdoc">Post-Doctoral</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Field of Study</label>
                                <input type="text" name="field_of_study" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#143f60] focus:border-transparent">
                            </div>
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Professional Sector</label>
                            <select name="sector" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#143f60] focus:border-transparent">
                                <option value="">Select sector</option>
                                <option value="academia">Academia</option>
                                <option value="industry">Industry</option>
                                <option value="research">Research Institute</option>
                                <option value="government">Government</option>
                                <option value="nonprofit">Non-Profit</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Fields of Expertise</label>
                            <div id="expertiseChips" class="flex flex-wrap gap-2 mb-3">
                                <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm cursor-pointer hover:bg-blue-200" data-expertise="Materials Science">Materials Science</span>
                                <span class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm cursor-pointer hover:bg-gray-200" data-expertise="Nanotechnology">Nanotechnology</span>
                                <span class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm cursor-pointer hover:bg-gray-200" data-expertise="Polymer Science">Polymer Science</span>
                                <span class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm cursor-pointer hover:bg-gray-200" data-expertise="Metallurgy">Metallurgy</span>
                                <span class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm cursor-pointer hover:bg-gray-200" data-expertise="Ceramics">Ceramics</span>
                                <span class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm cursor-pointer hover:bg-gray-200" data-expertise="Composites">Composites</span>
                                <span class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm cursor-pointer hover:bg-gray-200" data-expertise="Sustainability">Sustainability</span>
                            </div>
                            <input type="hidden" name="fields_of_expertise" id="fieldsOfExpertise" value="">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Research Interests (Max 200 words)</label>
                            <textarea name="research_interests" id="researchInterests" maxlength="5000" rows="5" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#143f60] focus:border-transparent resize-none"></textarea>
                            <div class="flex justify-between mt-2">
                                <p class="text-gray-600 text-sm">Describe your main research interests and contributions</p>
                                <span id="wordCount" class="text-gray-500 text-sm">0 words</span>
                            </div>
                        </div>

                        <div class="flex gap-3 mt-8">
                            <button type="button" class="flex-1 bg-gray-200 text-gray-800 py-3 rounded-lg font-semibold hover:bg-gray-300 transition-colors prev-step">Back</button>
                            <button type="button" class="flex-1 bg-[#143f60] text-white py-3 rounded-lg font-semibold hover:bg-[#0f2d45] transition-colors next-step">Next Step</button>
                        </div>
                    </div>

                    <div id="section4" class="step-section hidden">
                        <div class="mb-8">
                            <h2 class="text-2xl font-bold text-[#143f60] mb-2 flex items-center gap-2">
                                <span class="bg-[#143f60] text-white w-8 h-8 rounded-full flex items-center justify-center text-sm">4</span>
                                Institutional Engagement
                            </h2>
                            <p class="text-gray-600 ml-10">Details for institutional membership (if applicable)</p>
                        </div>

                        <div id="institutionalSection" class="hidden bg-gray-50 p-6 rounded-lg">
                            <div class="mb-6">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Number of Representatives</label>
                                <div class="flex items-center gap-4">
                                    <input type="range" name="num_representatives" min="1" max="100" value="1" class="flex-1" id="numRepresentatives">
                                    <span id="numRepValue" class="text-lg font-semibold text-[#143f60] w-12">1</span>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">Areas of Interest</label>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    @foreach (['Research Collaboration', 'Industry Partnerships', 'Student Programs', 'Conference Participation', 'Standards Development', 'Technical Working Groups'] as $area)
                                        <label class="flex items-center">
                                            <input type="checkbox" name="areas_of_interest[]" value="{{ $area }}" class="w-4 h-4 text-[#143f60] rounded">
                                            <span class="ml-2 text-gray-700">{{ $area }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <p class="text-gray-500 text-center py-8" id="noInstitutionalMsg">This section applies only to institutional membership. Please select institutional membership in Step 1 to complete this section.</p>

                        <div class="flex gap-3 mt-8">
                            <button type="button" class="flex-1 bg-gray-200 text-gray-800 py-3 rounded-lg font-semibold hover:bg-gray-300 transition-colors prev-step">Back</button>
                            <button type="button" class="flex-1 bg-[#143f60] text-white py-3 rounded-lg font-semibold hover:bg-[#0f2d45] transition-colors next-step">Next Step</button>
                        </div>
                    </div>

                    <div id="section5" class="step-section hidden">
                        <div class="mb-8">
                            <h2 class="text-2xl font-bold text-[#143f60] mb-2 flex items-center gap-2">
                                <span class="bg-[#143f60] text-white w-8 h-8 rounded-full flex items-center justify-center text-sm">5</span>
                                Fellowship Nomination Details
                            </h2>
                            <p class="text-gray-600 ml-10">Information for Fellow/Honors applicants</p>
                        </div>

                        <div id="fellowshipSection" class="hidden">
                            <div class="bg-amber-50 border border-amber-200 rounded-lg p-4 mb-6">
                                <p class="text-sm text-amber-800">This section is visible only for Fellow (FIAAM) and Distinguished Fellow (DFIAAM) nominations.</p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nominator Name</label>
                                    <input type="text" name="nominator_name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#143f60] focus:border-transparent">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nominator Email</label>
                                    <input type="email" name="nominator_email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#143f60] focus:border-transparent">
                                </div>
                            </div>

                            <div class="mb-6">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Nominator Institution</label>
                                <input type="text" name="nominator_institution" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#143f60] focus:border-transparent">
                            </div>

                            <div class="mb-6">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Nomination Statement</label>
                                <textarea name="nomination_statement" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#143f60] focus:border-transparent resize-none"></textarea>
                            </div>

                            <div class="mb-6">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Contribution Summary</label>
                                <textarea name="contribution_summary" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#143f60] focus:border-transparent resize-none"></textarea>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Curriculum Vitae (CV)</label>
                                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-[#143f60] transition-colors cursor-pointer file-upload" data-type="cv">
                                        <input type="file" name="cv_file" accept=".pdf,.doc,.docx" class="hidden" id="cvFile">
                                        <svg class="w-8 h-8 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"/>
                                        </svg>
                                        <p class="text-gray-600">Click to upload or drag and drop</p>
                                        <p class="text-xs text-gray-500">PDF, DOC or DOCX (max 5 MB)</p>
                                        <p id="cvFileName" class="text-sm text-[#143f60] mt-2 hidden"></p>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Recommendation Letters</label>
                                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-[#143f60] transition-colors cursor-pointer file-upload" data-type="recommendation">
                                        <input type="file" name="recommendation_files[]" accept=".pdf,.doc,.docx" multiple class="hidden" id="recommendationFiles">
                                        <svg class="w-8 h-8 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"/>
                                        </svg>
                                        <p class="text-gray-600">Click to upload or drag and drop</p>
                                        <p class="text-xs text-gray-500">PDF, DOC or DOCX (max 5 MB per file)</p>
                                        <p id="recommendationFileNames" class="text-sm text-[#143f60] mt-2 hidden"></p>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Publications / Patents</label>
                                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-[#143f60] transition-colors cursor-pointer file-upload" data-type="publication">
                                        <input type="file" name="publication_files[]" accept=".pdf,.doc,.docx" multiple class="hidden" id="publicationFiles">
                                        <svg class="w-8 h-8 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"/>
                                        </svg>
                                        <p class="text-gray-600">Click to upload or drag and drop</p>
                                        <p class="text-xs text-gray-500">PDF, DOC or DOCX (max 10 MB per file)</p>
                                        <p id="publicationFileNames" class="text-sm text-[#143f60] mt-2 hidden"></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <p class="text-gray-500 text-center py-8" id="noFellowshipMsg">This section applies only to Fellowship nominations. Please select Fellow/Honors membership in Step 1 to complete this section.</p>

                        <div class="flex gap-3 mt-8">
                            <button type="button" class="flex-1 bg-gray-200 text-gray-800 py-3 rounded-lg font-semibold hover:bg-gray-300 transition-colors prev-step">Back</button>
                            <button type="button" class="flex-1 bg-[#143f60] text-white py-3 rounded-lg font-semibold hover:bg-[#0f2d45] transition-colors next-step">Next Step</button>
                        </div>
                    </div>

                    <div id="section6" class="step-section hidden">
                        <div class="mb-8">
                            <h2 class="text-2xl font-bold text-[#143f60] mb-2 flex items-center gap-2">
                                <span class="bg-[#143f60] text-white w-8 h-8 rounded-full flex items-center justify-center text-sm">6</span>
                                Membership Duration
                            </h2>
                            <p class="text-gray-600 ml-10">Select your membership period</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-[#143f60] hover:bg-blue-50 transition-all">
                                <input type="radio" name="duration_years" value="1" class="w-5 h-5 text-[#143f60]">
                                <div class="ml-4">
                                    <p class="font-semibold text-gray-900">1 Year</p>
                                    <p class="text-sm text-gray-600">EUR 150 / year</p>
                                </div>
                            </label>

                            <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-[#143f60] hover:bg-blue-50 transition-all">
                                <input type="radio" name="duration_years" value="3" class="w-5 h-5 text-[#143f60]">
                                <div class="ml-4">
                                    <p class="font-semibold text-gray-900">3 Years</p>
                                    <p class="text-sm text-gray-600">EUR 400 (save 20%)</p>
                                </div>
                            </label>

                            <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-[#143f60] hover:bg-blue-50 transition-all">
                                <input type="radio" name="duration_years" value="5" class="w-5 h-5 text-[#143f60]">
                                <div class="ml-4">
                                    <p class="font-semibold text-gray-900">5 Years</p>
                                    <p class="text-sm text-gray-600">EUR 600 (save 20%)</p>
                                </div>
                            </label>

                            <label class="flex items-center p-4 border-2 border-[#143f60] rounded-lg cursor-pointer hover:bg-blue-50 transition-all bg-blue-50">
                                <input type="radio" name="is_lifetime" value="1" class="w-5 h-5 text-[#143f60]">
                                <div class="ml-4">
                                    <p class="font-semibold text-gray-900">Lifetime Membership</p>
                                    <p class="text-sm text-gray-600">EUR 2,500 (one-time)</p>
                                </div>
                            </label>
                        </div>

                        <div class="flex gap-3 mt-8">
                            <button type="button" class="flex-1 bg-gray-200 text-gray-800 py-3 rounded-lg font-semibold hover:bg-gray-300 transition-colors prev-step">Back</button>
                            <button type="button" class="flex-1 bg-[#143f60] text-white py-3 rounded-lg font-semibold hover:bg-[#0f2d45] transition-colors next-step">Next Step</button>
                        </div>
                    </div>

                    <div id="section7" class="step-section hidden">
                        <div class="mb-8">
                            <h2 class="text-2xl font-bold text-[#143f60] mb-2 flex items-center gap-2">
                                <span class="bg-[#143f60] text-white w-8 h-8 rounded-full flex items-center justify-center text-sm">7</span>
                                Declaration & Ethics Compliance
                            </h2>
                            <p class="text-gray-600 ml-10">Confirm your commitment to IAAM values</p>
                        </div>

                        <div class="bg-gray-50 p-6 rounded-lg space-y-4">
                            <label class="flex items-start">
                                <input type="checkbox" name="code_of_conduct" value="1" required class="mt-1 w-4 h-4 text-[#143f60] rounded">
                                <span class="ml-3 text-sm text-gray-700">I agree to uphold the <strong>IAAM Code of Conduct</strong> and professional ethics in all interactions</span>
                            </label>

                            <label class="flex items-start">
                                <input type="checkbox" name="confidentiality" value="1" required class="mt-1 w-4 h-4 text-[#143f60] rounded">
                                <span class="ml-3 text-sm text-gray-700">I commit to maintaining <strong>confidentiality</strong> of proprietary information shared within IAAM</span>
                            </label>

                            <label class="flex items-start">
                                <input type="checkbox" name="no_plagiarism" value="1" required class="mt-1 w-4 h-4 text-[#143f60] rounded">
                                <span class="ml-3 text-sm text-gray-700">I confirm that all information provided is <strong>original and truthful</strong>, with no plagiarism or misrepresentation</span>
                            </label>

                            <label class="flex items-start">
                                <input type="checkbox" name="conflict_interest" value="1" required class="mt-1 w-4 h-4 text-[#143f60] rounded">
                                <span class="ml-3 text-sm text-gray-700">I have disclosed any <strong>conflicts of interest</strong> relevant to my IAAM membership</span>
                            </label>

                            <label class="flex items-start">
                                <input type="checkbox" name="ethics_approval" value="1" required class="mt-1 w-4 h-4 text-[#143f60] rounded">
                                <span class="ml-3 text-sm text-gray-700">I confirm my research has received appropriate <strong>ethics approvals</strong> and follows institutional guidelines</span>
                            </label>

                            <label class="flex items-start">
                                <input type="checkbox" name="data_privacy" value="1" required class="mt-1 w-4 h-4 text-[#143f60] rounded">
                                <span class="ml-3 text-sm text-gray-700">I acknowledge the <strong>Privacy Policy</strong> and consent to my data being processed per GDPR requirements</span>
                            </label>
                        </div>

                        <div class="flex gap-3 mt-8">
                            <button type="button" class="flex-1 bg-gray-200 text-gray-800 py-3 rounded-lg font-semibold hover:bg-gray-300 transition-colors prev-step">Back</button>
                            <button type="button" class="flex-1 bg-[#143f60] text-white py-3 rounded-lg font-semibold hover:bg-[#0f2d45] transition-colors next-step">Review & Submit</button>
                        </div>
                    </div>

                    <div id="section8" class="step-section hidden">
                        <div class="mb-8">
                            <h2 class="text-2xl font-bold text-[#143f60] mb-2 flex items-center gap-2">
                                <span class="bg-[#143f60] text-white w-8 h-8 rounded-full flex items-center justify-center text-sm">8</span>
                                Review & Submit
                            </h2>
                            <p class="text-gray-600 ml-10">Verify your application before submission</p>
                        </div>

                        <div class="bg-gradient-to-br from-blue-50 to-blue-100 border border-blue-200 rounded-lg p-6 mb-6">
                            <h3 class="font-semibold text-gray-900 mb-3">Application Summary</h3>
                            <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <dt class="text-sm font-medium text-gray-600">Membership Type</dt>
                                    <dd id="summaryMembershipType" class="text-gray-900 font-semibold">-</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-600">Full Name</dt>
                                    <dd id="summaryFullName" class="text-gray-900 font-semibold">-</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-600">Email</dt>
                                    <dd id="summaryEmail" class="text-gray-900 font-semibold">-</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-600">Institution</dt>
                                    <dd id="summaryInstitution" class="text-gray-900 font-semibold">-</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-600">Duration</dt>
                                    <dd id="summaryDuration" class="text-gray-900 font-semibold">-</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-600">Expertise Areas</dt>
                                    <dd id="summaryExpertise" class="text-gray-900 font-semibold">-</dd>
                                </div>
                            </dl>
                        </div>

                        <button type="submit" class="w-full bg-[#143f60] text-white py-3 rounded-lg font-semibold hover:bg-[#0f2d45] transition-colors mb-3">Submit Membership Application</button>
                        <button type="button" class="w-full bg-gray-200 text-gray-800 py-3 rounded-lg font-semibold hover:bg-gray-300 transition-colors prev-step">Back to Review</button>
                    </div>
                </form>
            </div>

            <div class="mt-8 text-center text-gray-600 text-sm">
                <p>Need help? Contact IAAM Membership Office at <a href="mailto:membership@iaam.org" class="text-[#143f60] hover:underline">membership@iaam.org</a></p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('membershipForm');
            const sections = document.querySelectorAll('.step-section');
            const stepIndicators = document.querySelectorAll('.step-indicator');
            let currentStep = 1;
            const totalSteps = sections.length;

            function showStep(step) {
                sections.forEach(section => section.classList.add('hidden'));
                sections[step - 1].classList.remove('hidden');
                document.getElementById(`section${step}`).classList.remove('hidden');

                stepIndicators.forEach((indicator, index) => {
                    if (index < step) {
                        indicator.classList.add('bg-[#143f60]', 'text-white');
                        indicator.classList.remove('bg-white', 'bg-opacity-30', 'text-white');
                    } else if (index === step - 1) {
                        indicator.classList.add('bg-white', 'text-[#143f60]');
                        indicator.classList.remove('bg-opacity-30');
                    } else {
                        indicator.classList.add('bg-white', 'bg-opacity-30', 'text-white');
                        indicator.classList.remove('bg-[#143f60]', 'text-white');
                    }
                });

                window.scrollTo({ top: 0, behavior: 'smooth' });
            }

            document.querySelectorAll('.next-step').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (currentStep < totalSteps) {
                        currentStep++;
                        showStep(currentStep);
                    }
                });
            });

            document.querySelectorAll('.prev-step').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (currentStep > 1) {
                        currentStep--;
                        showStep(currentStep);
                    }
                });
            });

            document.querySelectorAll('.membership-type-option').forEach(option => {
                option.addEventListener('click', function() {
                    const type = this.dataset.type;
                    document.getElementById('institutionTypeDiv').classList.toggle('hidden', type !== 'institutional');
                    document.getElementById('institutionalSection').classList.toggle('hidden', type !== 'institutional');
                    document.getElementById('noInstitutionalMsg').classList.toggle('hidden', type === 'institutional');
                    document.getElementById('fellowshipSection').classList.toggle('hidden', type !== 'fellow');
                    document.getElementById('noFellowshipMsg').classList.toggle('hidden', type === 'fellow');
                });
            });

            document.querySelectorAll('#expertiseChips span').forEach(chip => {
                chip.addEventListener('click', function() {
                    this.classList.toggle('bg-blue-100');
                    this.classList.toggle('bg-gray-100');
                    this.classList.toggle('text-blue-800');
                    this.classList.toggle('text-gray-800');
                    updateExpertiseField();
                });
            });

            function updateExpertiseField() {
                const selected = Array.from(document.querySelectorAll('#expertiseChips span.bg-blue-100')).map(el => el.dataset.expertise);
                document.getElementById('fieldsOfExpertise').value = JSON.stringify(selected);
            }

            document.getElementById('researchInterests').addEventListener('input', function() {
                const words = this.value.trim().split(/\s+/).filter(w => w.length > 0).length;
                document.getElementById('wordCount').textContent = `${words} words`;
            });

            document.getElementById('numRepresentatives').addEventListener('input', function() {
                document.getElementById('numRepValue').textContent = this.value;
            });

            document.querySelectorAll('.file-upload').forEach(area => {
                const type = area.dataset.type;
                const input = area.querySelector('input[type="file"]');
                const fileNames = area.querySelector(`#${type}FileNames`);
                const fileName = area.querySelector(`#${type}FileName`);

                area.addEventListener('click', () => input.click());

                area.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    area.classList.add('border-[#143f60]', 'bg-blue-50');
                });

                area.addEventListener('dragleave', () => {
                    area.classList.remove('border-[#143f60]', 'bg-blue-50');
                });

                area.addEventListener('drop', (e) => {
                    e.preventDefault();
                    input.files = e.dataTransfer.files;
                    updateFileDisplay();
                });

                input.addEventListener('change', updateFileDisplay);

                function updateFileDisplay() {
                    if (input.files.length > 0) {
                        if (input.multiple) {
                            fileNames.textContent = `${input.files.length} file(s) selected`;
                            fileNames.classList.remove('hidden');
                        } else {
                            fileName.textContent = input.files[0].name;
                            fileName.classList.remove('hidden');
                        }
                    }
                }
            });

            form.addEventListener('submit', function(e) {
                if (currentStep !== totalSteps) {
                    e.preventDefault();
                }
            });

            showStep(1);
        });
    </script>

    <style>
        .step-section {
            animation: fadeIn 0.3s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style> 
@endsection--}}


@extends('layouts.afterlogin')

@section('content')
<style>
    :root{
        --iaam-blue:#143f60;
        --soft-gray:#f4f6f8;
        --border:#e5e7eb;
        --success:#22c55e;
    }
    .iaam-header{background:var(--iaam-blue);color:#fff;padding:30px}
    .stepper{display:flex;justify-content:space-between;align-items:center;margin:25px 0}
    .step{flex:1;text-align:center;font-size:13px;color:#9ca3af}
    .step.active,.step.done{color:var(--success);font-weight:600}
    .step i{display:inline-flex;width:38px;height:38px;border-radius:50%;align-items:center;justify-content:center;background:#eef2f7;margin-bottom:6px}
    .step.active i{background:var(--iaam-blue);color:#fff}
    .step.done i{background:#dcfce7;color:#15803d}

    .progress-bar{height:4px;background:#d1d5db;position:relative;margin:10px 0 25px}
    .progress-fill{height:4px;background:#111827;width:0%;transition:.3s}

    .card{border-radius:10px;border:1px solid var(--border);padding:25px}
    .hidden{display:none}

    .toggle{display:flex;background:#eee;border-radius:30px;padding:4px}
    .toggle button{flex:1;border:0;background:transparent;padding:8px;border-radius:25px}
    .toggle .active{background:#fff;font-weight:600}

    .radio-card{border:1px solid var(--border);padding:15px;border-radius:8px;margin-bottom:12px;cursor:pointer}
    .radio-card:hover{border-color:var(--iaam-blue)}

    .btn-primary{background:var(--iaam-blue);border:0}
</style>

<div class="iaam-header">
    <h3>IAAM Membership Application</h3>
    <p class="mb-0">International Association of Advanced Materials</p>
</div>

<div class="container py-4">

    {{-- STEPPER --}}
    <div class="progress-bar">
        <div class="progress-fill" id="progressFill"></div>
    </div>
    <div class="stepper">
        <div class="step active" data-step="1"><i>👤</i><br>Membership Type</div>
        <div class="step" data-step="2"><i>🧑</i><br>Applicant Info</div>
        <div class="step" data-step="3"><i>🎓</i><br>Background</div>
        <div class="step" data-step="4"><i>🏢</i><br>Engagement</div>
        <div class="step" data-step="5"><i>🏅</i><br>Fellowship</div>
    </div>

    <form>

        {{-- STEP 1 --}}
        <div class="step-content" id="step1">
            <div class="card">
                <h5>Membership Type Selection</h5>

                <h6 class="mt-3">Individual Membership</h6>
                <label class="radio-card">
                    <input type="radio" name="membership_type"> Student Membership
                </label>
                <label class="radio-card">
                    <input type="radio" name="membership_type"> Regular Membership
                </label>
                <label class="radio-card">
                    <input type="radio" name="membership_type"> Senior Membership
                </label>

                <h6 class="mt-4 text-warning">Fellow & Honors (Nomination Required)</h6>
                <label class="radio-card border-warning">
                    <input type="radio" name="membership_type" value="fiaam"> Fellow of IAAM (FIAAM)
                </label>
                <label class="radio-card border-warning">
                    <input type="radio" name="membership_type" value="dfiaam"> Distinguished Fellow of IAAM (DFIAAM)
                </label>

                <h6 class="mt-4">Institutional Membership</h6>
                <label class="radio-card">
                    <input type="radio" name="membership_type" value="institutional"> Institutional Membership
                </label>
            </div>
        </div>

        {{-- STEP 2 --}}
        <div class="step-content hidden" id="step2">
            <div class="card">
                <h5>Applicant Information</h5>

                <div class="toggle my-3">
                    <button type="button" class="active" id="btnIndividual">Individual Applicant</button>
                    <button type="button" id="btnInstitution">Institutional Applicant</button>
                </div>

                <div id="individualForm">
                    <div class="row">
                        <div class="col-md-4 mb-3"><label>Title *</label><input class="form-control"></div>
                        <div class="col-md-4 mb-3"><label>First Name *</label><input class="form-control"></div>
                        <div class="col-md-4 mb-3"><label>Last Name *</label><input class="form-control"></div>
                        <div class="col-md-6 mb-3"><label>Email *</label><input class="form-control"></div>
                        <div class="col-md-6 mb-3"><label>Phone *</label><input class="form-control"></div>
                        <div class="col-md-6 mb-3"><label>Nationality *</label><input class="form-control"></div>
                        <div class="col-md-6 mb-3"><label>Institution *</label><input class="form-control"></div>
                    </div>
                </div>

                <div id="institutionForm" class="hidden">
                    <div class="row">
                        <div class="col-md-6 mb-3"><label>Institution Name *</label><input class="form-control"></div>
                        <div class="col-md-6 mb-3"><label>Contact Person *</label><input class="form-control"></div>
                        <div class="col-md-6 mb-3"><label>Email *</label><input class="form-control"></div>
                        <div class="col-md-6 mb-3"><label>Phone *</label><input class="form-control"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- STEP 3 --}}
        <div class="step-content hidden" id="step3">
            <div class="card">
                <h5>Academic / Professional Background</h5>
                <div class="row">
                    <div class="col-md-6 mb-3"><label>Highest Qualification *</label><input class="form-control"></div>
                    <div class="col-md-6 mb-3"><label>Professional Sector *</label><input class="form-control"></div>
                    <div class="col-md-12 mb-3">
                        <label>Research Summary (200 words)</label>
                        <textarea class="form-control" rows="4"></textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- STEP 4 --}}
        <div class="step-content hidden" id="step4">
            <div class="card">
                <h5>Institutional Engagement Details</h5>
                <div class="mb-3"><label>No. of Representatives</label><input type="number" class="form-control" value="1"></div>
                <div class="row">
                    <div class="col-md-6"><input type="checkbox"> Conference Participation</div>
                    <div class="col-md-6"><input type="checkbox"> Research Collaboration</div>
                    <div class="col-md-6"><input type="checkbox"> Joint Publications</div>
                    <div class="col-md-6"><input type="checkbox"> Industry Partnerships</div>
                </div>
            </div>
        </div>

        {{-- STEP 5 --}}
        <div class="step-content hidden" id="step5">
            <div class="card text-center">
                <h5>Fellowship Nomination Details</h5>
                <p class="text-muted">
                    This section applies only for FIAAM / DFIAAM applications.
                    You may proceed if not applicable.
                </p>
            </div>
        </div>

        {{-- NAV --}}
        <div class="d-flex justify-content-between mt-4">
            <button type="button" class="btn btn-outline-secondary" onclick="prevStep()">Previous</button>
            <button type="button" class="btn btn-primary" onclick="nextStep()">Next Step</button>
        </div>
    </form>
</div>

<script>
let currentStep=1;
const totalSteps=5;

function showStep(step){
    document.querySelectorAll('.step-content').forEach(s=>s.classList.add('hidden'));
    document.getElementById('step'+step).classList.remove('hidden');

    document.querySelectorAll('.step').forEach(s=>{
        s.classList.remove('active','done');
        if(s.dataset.step < step) s.classList.add('done');
        if(s.dataset.step == step) s.classList.add('active');
    });

    document.getElementById('progressFill').style.width=((step-1)/(totalSteps-1))*100+'%';
}

function nextStep(){ if(currentStep<totalSteps){ currentStep++; showStep(currentStep);} }
function prevStep(){ if(currentStep>1){ currentStep--; showStep(currentStep);} }

document.getElementById('btnIndividual').onclick=()=>{
    btnIndividual.classList.add('active');
    btnInstitution.classList.remove('active');
    individualForm.classList.remove('hidden');
    institutionForm.classList.add('hidden');
};

document.getElementById('btnInstitution').onclick=()=>{
    btnInstitution.classList.add('active');
    btnIndividual.classList.remove('active');
    institutionForm.classList.remove('hidden');
    individualForm.classList.add('hidden');
};

showStep(1);
</script>
@endsection
