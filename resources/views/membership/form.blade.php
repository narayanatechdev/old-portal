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
  --bg:#f5f7fb;
  --card:#ffffff;
  --ink:#0f172a;
  --muted:#64748b;
  --line:#e5e7eb;

  --nav:#1f3b5b;           /* topbar navy */
  --primary:#1f3b5b;
  --primary-2:#2b4b72;

  --gold-bg:#fff7e6;
  --gold-line:#f3c977;

  --shadow: 0 10px 28px rgba(15, 23, 42, .08);
  --radius:14px;
}

*{ box-sizing:border-box; }
body{
  margin:0;
  font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial;
  background:var(--bg);
  color:var(--ink);
}
.container{
  /* width:min(980px, 92vw); */
  margin:0 auto;
}

/* Topbar */
.topbar{
  background:var(--nav);
  padding:22px 0;
  color:#fff;
}
.topbar__title{
  font-weight:700;
  font-size:20px;
  letter-spacing:.2px;
}
.topbar__subtitle{
  margin-top:4px;
  opacity:.9;
  font-size:13px;
}

/* Stepper */
.stepper{
  position:relative;
  margin:18px 0 16px;
  padding:14px 14px 6px;
}
.stepper__track{
  position:absolute;
  left:14px; right:14px;
  top:26px;
  height:6px;
  background:#dbe3ef;
  border-radius:999px;
}
.stepper__row{
  position:relative;
  display:grid;
  grid-template-columns: repeat(8, 1fr);
  gap:10px;
  align-items:start;
}
.stepper__item{
  display:flex;
  flex-direction:column;
  align-items:center;
  text-align:center;
  min-width:0;
}
.stepper__dot{
  width:36px; height:36px;
  border-radius:999px;
  display:grid;
  place-items:center;
  background:#e9eef7;
  border:2px solid #cdd8ea;
  box-shadow: 0 6px 16px rgba(15,23,42,.06);
}
.stepper__emoji{ font-size:16px; }
.stepper__text{
  margin-top:8px;
  font-size:11px;
  color:var(--muted);
  line-height:1.2;
  max-width:90px;
}

/* Step states */
.stepper__item.active .stepper__dot{
  background:#fff;
  border-color: var(--primary);
}
.stepper__item.active .stepper__text{
  color:var(--ink);
  font-weight:600;
}
.stepper__item.done .stepper__dot{
  background: var(--primary);
  border-color: var(--primary);
}
.stepper__item.done .stepper__emoji{ filter: brightness(200%); }
.stepper__item.done .stepper__text{ color:var(--muted); }

/* Card */
.card{
  background:var(--card);
  border:1px solid var(--line);
  border-radius:var(--radius);
  box-shadow:var(--shadow);
  padding:26px;
  margin-bottom:30px;
}
.card__title{
  margin:0 0 16px;
  font-size:22px;
}

/* Blocks */
.block{ margin-top:18px; }
.block__title{
  margin:0 0 10px;
  font-size:14px;
  color:var(--ink);
  font-weight:700;
}
.block__head{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:10px;
  margin-bottom:10px;
}
.block--highlight{
  background: var(--gold-bg);
  border:1px solid var(--gold-line);
  border-radius:12px;
  padding:14px;
}

/* Pill */
.pill{
  font-size:11px;
  font-weight:700;
  color:#7a4a00;
  background:#ffe3b3;
  border:1px solid #f6c36d;
  padding:5px 10px;
  border-radius:999px;
}

/* Choices */
.choice{
  display:flex;
  gap:12px;
  align-items:flex-start;
  border:1px solid var(--line);
  border-radius:12px;
  padding:14px;
  background:#fff;
  cursor:pointer;
  transition: transform .06s ease, border-color .12s ease, box-shadow .12s ease;
  margin-bottom:10px;
}
.choice:hover{
  border-color:#cbd5e1;
  box-shadow: 0 10px 24px rgba(15,23,42,.06);
}
.choice--gold{
  border-color: #f2d08a;
  background: #fffdf6;
}
.choice__radio{
  margin-top:4px;
  width:16px;
  height:16px;
}
.choice__content{
  display:flex;
  flex-direction:column;
  gap:4px;
}
.choice__heading{
  font-weight:700;
  font-size:13px;
}
.choice__desc{
  font-size:12px;
  color:var(--muted);
  line-height:1.35;
}

/* Checked state (pure CSS) */
.choice:has(input:checked){
  border-color: var(--primary);
  box-shadow: 0 12px 26px rgba(31,59,91,.14);
}
.choice--gold:has(input:checked){
  border-color: #cc9a2e;
}

/* Note */
.note{
  margin-top:16px;
  border:1px solid #cfe0ff;
  background:#f2f7ff;
  color:#1b3a6a;
  padding:12px 14px;
  border-radius:12px;
  font-size:12px;
  line-height:1.4;
}

/* Actions */
.actions{
  display:flex;
  justify-content:space-between;
  gap:12px;
  margin-top:18px;
}
.btn{
  border-radius:10px;
  padding:10px 16px;
  font-weight:700;
  border:1px solid transparent;
  cursor:pointer;
  font-size:13px;
}
.btn--ghost{
  background:#fff;
  border-color:#cbd5e1;
  color:#334155;
}
.btn--primary{
  background: var(--primary);
  color:#fff;
}
.btn--primary:hover{ background: var(--primary-2); }

/* Footer links */
.footer-links{
  margin-top:18px;
  display:flex;
  justify-content:center;
  gap:18px;
  flex-wrap:wrap;
}
.link{
  font-size:12px;
  color:#1b4d8f;
  text-decoration:none;
}
.link:hover{ text-decoration:underline; }

/* Responsive */
@media (max-width: 880px){
  .stepper__row{ grid-template-columns: repeat(4, 1fr); row-gap:14px; }
  .stepper__track{ top:22px; }
  .card{ padding:18px; }
}

</style>   
<header class="topbar">
    <div class="container">
      <div class="topbar__title">IAAM Membership Application</div>
      <div class="topbar__subtitle">International Association of Advanced Materials</div>
    </div>
  </header> 
  <main class="container">
    <section class="stepper">
      <div class="stepper__track"></div>

      <div class="stepper__row">
        <div class="stepper__item active">
          <div class="stepper__dot"><span class="stepper__emoji">👤</span></div>
          <div class="stepper__text">Membership Type</div>
        </div>
        <div class="stepper__item idle">
          <div class="stepper__dot"><span class="stepper__emoji">👥</span></div>
          <div class="stepper__text">Applicant Info</div>
        </div>
        <div class="stepper__item idle">
          <div class="stepper__dot"><span class="stepper__emoji">🎓</span></div>
          <div class="stepper__text">Background</div>
        </div>
        <div class="stepper__item idle">
          <div class="stepper__dot"><span class="stepper__emoji">🏢</span></div>
          <div class="stepper__text">Engagement</div>
        </div>
        <div class="stepper__item idle">
          <div class="stepper__dot"><span class="stepper__emoji">🎖️</span></div>
          <div class="stepper__text">Fellowship</div>
        </div>
        <div class="stepper__item idle">
          <div class="stepper__dot"><span class="stepper__emoji">📅</span></div>
          <div class="stepper__text">Duration</div>
        </div>
        <div class="stepper__item idle">
          <div class="stepper__dot"><span class="stepper__emoji">📄</span></div>
          <div class="stepper__text">Declaration</div>
        </div>
        <div class="stepper__item idle">
          <div class="stepper__dot"><span class="stepper__emoji">✈️</span></div>
          <div class="stepper__text">Submit</div>
        </div>
      </div>
    </section>

    <section class="card">
      <h2 class="card__title">Membership Type Selection</h2>

      <form>
        <div class="block">
          <h3 class="block__title">Individual Membership</h3>

          <label class="choice">
            <input class="choice__radio" type="radio" name="membership_type" value="student" required>
            <span class="choice__content">
              <span class="choice__heading">Student Membership</span>
              <span class="choice__desc">For undergraduate and graduate students actively enrolled in academic programs</span>
            </span>
          </label>

          <label class="choice">
            <input class="choice__radio" type="radio" name="membership_type" value="regular">
            <span class="choice__content">
              <span class="choice__heading">Regular Membership</span>
              <span class="choice__desc">For researchers, professionals, and faculty members in materials science and related fields</span>
            </span>
          </label>

          <label class="choice">
            <input class="choice__radio" type="radio" name="membership_type" value="senior">
            <span class="choice__content">
              <span class="choice__heading">Senior Membership</span>
              <span class="choice__desc">For established researchers and professionals with significant contributions to the field</span>
            </span>
          </label>
        </div>

        <div class="block block--highlight">
          <div class="block__head">
            <h3 class="block__title">Fellow &amp; Honors</h3>
            <span class="pill">Nomination Required</span>
          </div>

          <label class="choice choice--gold">
            <input class="choice__radio" type="radio" name="membership_type" value="fiaam">
            <span class="choice__content">
              <span class="choice__heading">Fellow of IAAM (FIAAM)</span>
              <span class="choice__desc">Prestigious recognition for outstanding contributions to advanced materials research</span>
            </span>
          </label>

          <label class="choice choice--gold">
            <input class="choice__radio" type="radio" name="membership_type" value="dfiaam">
            <span class="choice__content">
              <span class="choice__heading">Distinguished Fellow of IAAM (DFIAAM)</span>
              <span class="choice__desc">Highest honor for exceptional lifetime achievements in materials science</span>
            </span>
          </label>
        </div>

        <div class="block">
          <h3 class="block__title">Institutional Membership</h3>

          <label class="choice">
            <input class="choice__radio" type="radio" name="membership_type" value="institutional">
            <span class="choice__content">
              <span class="choice__heading">Institutional Membership</span>
              <span class="choice__desc">For universities, research institutes, government organizations, and industry partners</span>
            </span>
          </label>
        </div>

        <div class="note">
          <strong>Note:</strong> All membership types include access to IAAM conferences, publications, networking opportunities,
          and professional development resources. Fellowship nominations require endorsement from existing IAAM Fellows.
        </div>

        <div class="actions">
          <button type="button" class="btn btn--ghost">Previous</button>
          <button type="button" class="btn btn--primary">Next Step</button>
        </div>

        <div class="footer-links">
          <a href="#" class="link">Download Membership Guidelines</a>
          <a href="#" class="link">Contact IAAM Membership Office</a>
        </div>
      </form>
    </section>
  </main>
@endsection