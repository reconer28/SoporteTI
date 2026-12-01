<form method="POST" action="{{ route('admin.tickets.status', $solicitud) }}" class="row g-2 align-items-end mt-2">
    @csrf
    @method('PATCH')
    <div class="col-sm-7">
        <label class="form-label" for="estadoDetalle">Estado de la solicitud</label>
        <select class="form-select" name="status" id="estadoDetalle">
            @foreach (\App\Models\SupportTicket::STATUSES as $opcion)
                <option value="{{ $opcion }}" @selected(old('status', $solicitud->status) === $opcion)>{{ ucfirst($opcion) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-sm-5">
        <button class="btn btn-primary w-100" type="submit">Actualizar estado</button>
    </div>
</form>
