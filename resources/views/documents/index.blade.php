@extends('components.app-layout')

@section('title', 'Documents')

@section('content')
<!-- Enhanced Documents Page with AAMUSTED Brand -->
<div class="relative min-h-screen bg-gradient-to-br from-slate-50 via-secondary-50 to-primary-50">
    <!-- Decorative Background Elements -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-10 -left-10 w-40 h-40 bg-gradient-to-br from-primary-100 to-secondary-200 rounded-full opacity-20 blur-3xl"></div>
        <div class="absolute -top-5 -right-5 w-32 h-32 bg-gradient-to-br from-secondary-100 to-accent-200 rounded-full opacity-20 blur-2xl"></div>
        <div class="absolute -bottom-5 left-1/2 transform -translate-x-1/2 w-36 h-36 bg-gradient-to-br from-accent-100 to-primary-200 rounded-full opacity-20 blur-3xl"></div>
    </div>
    
    <div class="relative z-10 px-4 sm:px-6 lg:px-8 py-8">
        <div class="max-w-7xl mx-auto space-y-8">
            <!-- Enhanced Header -->
            <div class="backdrop-blur-sm bg-white/80 rounded-3xl shadow-xl p-8 border border-white/20">
                <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
                    <div class="flex items-center space-x-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-primary-600 via-primary-700 to-primary-800 rounded-2xl flex items-center justify-center shadow-2xl transform rotate-3 hover:rotate-6 transition-transform duration-300">
                            <i class="fas fa-file-alt text-white text-2xl"></i>
                        </div>
                        
                        <!-- Document Badge -->
                        <div class="inline-flex items-center px-4 py-2 bg-secondary-100 text-secondary-800 rounded-full text-sm font-semibold mb-4">
                            <i class="fas fa-folder mr-2"></i>
                            Document Management
                        </div>
                        
                        <div>
                            <h1 class="text-3xl font-bold mb-2" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 50%, #9E1C60 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Documents</h1>
                            <p class="text-gray-600 mt-2">Manage and print your alumni documents and files</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <a href="{{ route('documents.create') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-primary-600 to-primary-800 text-white font-semibold rounded-2xl hover:from-primary-700 hover:to-primary-900 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                            <i class="fas fa-plus mr-3"></i>
                            Upload Document
                        </a>
                        <a href="{{ route('documents.bulk.create') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-accent-600 to-accent-800 text-white font-semibold rounded-2xl hover:from-accent-700 hover:to-accent-900 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                            <i class="fas fa-upload mr-3"></i>
                            Bulk Upload
                        </a>
                    </div>
                </div>
            </div>

            <!-- Enhanced Filters -->
            <div class="backdrop-blur-sm bg-white/80 rounded-3xl shadow-xl p-6 border border-white/20">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-gradient-to-r from-secondary-600 to-secondary-800 rounded-2xl flex items-center justify-center shadow-xl mr-4">
                        <i class="fas fa-filter text-white text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 50%, #9E1C60 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Filter Documents</h3>
                        <p class="text-gray-600 text-sm">Search and filter your document library</p>
                    </div>
                </div>
                
                <form method="GET" action="{{ route('documents.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <!-- Search -->
                    <div class="md:col-span-2 relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}"
                               placeholder="Search documents..."
                               class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 bg-white">
                    </div>

                    <!-- Category Filter -->
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-layer-group text-gray-400"></i>
                        </div>
                        <select name="category" class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-secondary-500 focus:border-secondary-500 bg-white">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status Filter -->
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-toggle-on text-gray-400"></i>
                        </div>
                        <select name="status" class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-accent-500 focus:border-accent-500 bg-white">
                            <option value="">All Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-2">
                        <button type="submit" class="flex-1 px-4 py-3 bg-gradient-to-r from-primary-600 to-secondary-600 text-white font-semibold rounded-xl hover:from-primary-700 hover:to-secondary-700 transition-all duration-300 shadow-lg hover:shadow-xl">
                            <i class="fas fa-search mr-2"></i>
                            Filter
                        </button>
                        
                        @if(request()->hasAny(['search', 'category', 'status']))
                            <a href="{{ route('documents.index') }}" class="px-4 py-3 border-2 border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-all duration-300">
                                <i class="fas fa-times"></i>
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Enhanced Documents Table -->
            <div class="backdrop-blur-sm bg-white/90 rounded-3xl shadow-xl border border-white/20 overflow-hidden">
                <div class="px-8 py-6 border-b border-gray-200/50">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-xl font-bold" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 50%, #9E1C60 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Document Library</h3>
                            <p class="text-gray-600 mt-1">Manage your uploaded documents and files</p>
                        </div>
                        <div class="w-10 h-10 bg-accent-100 rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-file-alt text-accent-600"></i>
                        </div>
                    </div>
                </div>
                
                @if($documents->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200/50">
                            <thead class="bg-gray-50/50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Document</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Category</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Size</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Prints</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Uploaded</th>
                                    <th class="px-6 py-4 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white/50 divide-y divide-gray-200/50">
                        @foreach($documents as $document)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div class="h-10 w-10 rounded-lg flex items-center justify-center" style="background-color: {{ $document->category->color }}20;">
                                                <i class="{{ $document->category->icon }} text-sm" style="color: {{ $document->category->color }};"></i>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $document->title }}
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                {{ $document->file_name }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium" 
                                          style="background-color: {{ $document->category->color }}20; color: {{ $document->category->color }};">
                                        {{ $document->category->name }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $document->file_size_formatted }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $document->print_count }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($document->is_active)
                                        <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-semibold bg-accent-100 text-accent-800">
                                            Active
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-semibold bg-red-100 text-red-800">
                                            Inactive
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <div>{{ $document->created_at->format('M d, Y') }}</div>
                                    <div class="text-xs">by {{ $document->uploader->name }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex justify-end space-x-2">
                                        <!-- View -->
                                        <a href="{{ route('documents.show', $document) }}" class="p-2 text-primary-600 hover:text-primary-800 hover:bg-primary-50 rounded-lg transition-all duration-200" title="View Document">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        
                                        <!-- Download -->
                                        <a href="{{ route('documents.download', $document) }}" class="p-2 text-accent-600 hover:text-accent-800 hover:bg-accent-50 rounded-lg transition-all duration-200" title="Download">
                                            <i class="fas fa-download"></i>
                                        </a>
                                        
                                        <!-- Print -->
                                        @if($document->canBePrinted())
                                            <form action="{{ route('documents.print', $document) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="p-2 text-secondary-600 hover:text-secondary-800 hover:bg-secondary-50 rounded-lg transition-all duration-200" title="Print">
                                                    <i class="fas fa-print"></i>
                                                </button>
                                            </form>
                                        @endif
                                        
                                        <!-- Edit -->
                                        <a href="{{ route('documents.edit', $document) }}" class="p-2 text-primary-600 hover:text-primary-800 hover:bg-primary-50 rounded-lg transition-all duration-200" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        
                                        <!-- Toggle Status -->
                                        <form action="{{ route('documents.toggle-status', $document) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="p-2 text-secondary-600 hover:text-secondary-800 hover:bg-secondary-50 rounded-lg transition-all duration-200" title="Toggle Status">
                                                <i class="fas fa-{{ $document->is_active ? 'pause' : 'play' }}"></i>
                                            </button>
                                        </form>
                                        
                                        <!-- Delete -->
                                        <form action="{{ route('documents.destroy', $document) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this document?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-red-600 hover:text-red-800 hover:bg-red-50 rounded-lg transition-all duration-200" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
                @else
                    <div class="text-center py-16">
                        <div class="w-20 h-20 bg-gradient-to-br from-primary-100 to-primary-200 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-xl">
                            <i class="fas fa-file-alt text-3xl text-primary-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">No Documents Found</h3>
                        <p class="text-gray-600 mb-8 max-w-md mx-auto">
                            @if(request()->hasAny(['search', 'category', 'status']))
                                Try adjusting your filters or search terms to find documents.
                            @else
                                Get started by uploading your first document to the library.
                            @endif
                        </p>
                        @if(!request()->hasAny(['search', 'category', 'status']))
                            <a href="{{ route('documents.create') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-primary-600 to-primary-800 text-white font-semibold rounded-2xl hover:from-primary-700 hover:to-primary-900 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                                <i class="fas fa-plus mr-3"></i>
                                Upload First Document
                            </a>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Enhanced Pagination -->
            @if($documents->hasPages())
                <div class="flex justify-center mt-8">
                    <div class="backdrop-blur-sm bg-white/80 rounded-2xl shadow-lg p-4 border border-white/20">
                        {{ $documents->appends(request()->query())->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
