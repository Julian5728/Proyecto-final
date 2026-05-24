<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Ticket #{{ $ticket->id }}</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #333; line-height: 1.6; }
        .header { border-bottom: 2px solid #4f46e5; padding-bottom: 10px; margin-bottom: 20px; }
        .title { font-size: 24px; color: #4f46e5; margin: 0; }
        .meta-table { width: 100%; margin-bottom: 30px; border-collapse: collapse; }
        .meta-table td { padding: 8px; border-bottom: 1px solid #eee; }
        .meta-label { font-weight: bold; color: #555; width: 30%; }
        .section-title { font-size: 18px; border-left: 4px solid #4f46e5; padding-left: 10px; color: #333; margin-top: 20px; }
        .content { background: #f9f9f9; padding: 15px; border-radius: 5px; border: 1px solid #edf2f7; }
        .badge { background: #e0e7ff; color: #4338ca; padding: 3px 8px; border-radius: 10px; font-size: 12px; font-weight: bold; }
    </style>
</head>
<body>

    <div class="header">
        <h1 class="title">REPORTE TÉCNICO DE SOPORTE</h1>
        <p style="margin: 5px 0 0 0; color: #4a5568;">Sistema Helpdesk UDG</p>
    </div>

    <table class="meta-table">
        <tr>
            <td class="meta-label">ID del Ticket:</td>
            <td>#{{ $ticket->id }}</td>
        </tr>
        <tr>
            <td class="meta-label">Asunto / Título:</td>
            <td style="font-weight: bold;">{{ $ticket->title }}</td>
        </tr>
        <tr>
            <td class="meta-label">Estado Actual:</td>
            <td><span class="badge">{{ strtoupper($ticket->status) }}</span></td>
        </tr>
        <tr>
            <td class="meta-label">Prioridad:</td>
            <td>{{ strtoupper($ticket->priority) }}</td>
        </tr>
        <tr>
            <td class="meta-label">Categorías:</td>
            <td>
                @foreach($ticket->categories as $category)
                    {{ $category->name }}{{ !$loop->last ? ', ' : '' }}
                @endforeach
            </td>
        </tr>
    </table>

    <div class="section-title">Descripción de la Incidencia</div>
    <div class="content">
        {{ $ticket->description }}
    </div>

</body>
</html>