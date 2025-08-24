@php($title = 'Settings')
@extends('settings::layout')
@section('content')
    <div class="container py-4">
        <div class="d-flex align-items-center mb-3">
            <h1 class="h4 m-0">Settings</h1>
        </div>
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <form method="POST" action="{{ route(config('settings.ui.route_name_prefix') . 'update') }}" novalidate>
            @csrf
            <ul class="nav nav-tabs" role="tablist">
                @foreach ($sections as $k => $section)
                    <li class="nav-item" role="presentation">
                        <button class="nav-link @if ($loop->first) active @endif" data-bs-toggle="tab"
                            data-bs-target="#tab-{{ $k }}" type="button" role="tab">
                            @if (!empty($section['icon']))
                                <i class="bi {{ $section['icon'] }} me-1"></i>
                            @endif
                            {{ $section['title'] }}
                        </button>
                    </li>
                @endforeach
            </ul>
            <div class="tab-content border border-top-0 p-3 rounded-bottom">
                @foreach ($sections as $k => $section)
                    <div class="tab-pane fade @if ($loop->first) show active @endif"
                        id="tab-{{ $k }}" role="tabpanel">
                        <div class="row g-3">
                            @foreach ($section['fields'] as $field)
                                @php($key = $field['key'])
                                @php($type = $field['type'] ?? 'text')
                                @php($label = $field['label'] ?? ucfirst(str_replace('_', ' ', $key)))
                                @php($val = old($key, $values[$key] ?? ''))
                                <div class="col-12 col-md-6">
                                    <label class="form-label">{{ $label }}</label>
                                    @if ($type === 'select')
                                        <select name="{{ $key }}"
                                            class="form-select @error($key) is-invalid @enderror"
                                            @if (!empty($field['input_attr'])) @foreach ($field['input_attr'] as $attr => $v) {{ $attr }}="{{ $v }}" @endforeach @endif>
                                            <option value="">-- Select --</option>
                                            @foreach ($field['options'] ?? [] as $ov => $ot)
                                                <option value="{{ $ov }}" @selected($val == $ov)>
                                                    {{ $ot }}</option>
                                            @endforeach
                                        </select>
                                    @elseif($type === 'textarea')
                                        <textarea name="{{ $key }}" class="formcontrol @error($key) is-invalid @enderror" rows="4"
                                            placeholder="{{ $field['placeholder'] ?? '' }}"
                                            @if (!empty($field['input_attr'])) @foreach ($field['input_attr'] as $attr => $v) {{ $attr }}="{{ $v }}" @endforeach @endif>{{ $val }}</textarea>
                                    @else
                                        <input type="{{ $type }}" name="{{ $key }}"
                                            value="{{ $type !== 'password' ? $val : '' }}"
                                            class="form-control @error($key) is-invalid @enderror"
                                            placeholder="{{ $field['placeholder'] ?? '' }}"
                                            @if (!empty($field['input_attr'])) @foreach ($field['input_attr'] as $attr => $v) {{ $attr }}="{{ $v }}" @endforeach @endif />
                                    @endif
                                    @error($key)
                                        <div class="invalid-feedback">{{ $message }}
                                        </div>
                                    @enderror
                                    @if (!empty($field['help']))
                                        <div class="form-text">{{ $field['help'] }}
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="d-flex justify-content-end mt-3">
                <button class="btn btn-dark" type="submit">Save Changes</button>
            </div>
        </form>
    </div>
@endsection
