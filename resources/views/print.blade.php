<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Printable Labels</title>

  <style>
    /* Basic print reset */
    @page { margin: 10mm; }
    body { font-family: Arial, sans-serif; font-size: {{ $fontSize }}px; margin: 0; }

    .labels {
      display: flex;
      flex-wrap: wrap;
      gap: {{ $labelPadding }}mm;
      /* center grid on page */
      justify-content: flex-start;
    }

    .label {
      /* adjust width to fit labelsPerRow (simple calc) */
      box-sizing: border-box;
      width: calc((100% - ({{ $labelsPerRow }} - 1) * {{ $labelPadding }}mm) / {{ $labelsPerRow }});
      padding: 6px;
      border: 1px dashed #666;
      text-align: center;
      page-break-inside: avoid;
    }

    .barcode-img {
      display: block;
      margin: 0 auto 6px auto;
      max-width: 100%;
      height: auto;
    }

    .product-name {
      font-size: {{ $fontSize }}px;
      word-wrap: break-word;
    }

    /* Print styles to remove backgrounds etc */
    @media print {
      .label { border: 1px solid #000; }
    }
  </style>
</head>
<body>
  <div style="padding:10px;">
    <div style="margin-bottom:10px;">
      <button onclick="window.print()" style="padding:8px 12px; font-size:14px;">Print</button>
    </div>

    <div class="labels">
      @foreach ($labels as $label)
        <div class="label">
          <img class="barcode-img" src="data:image/png;base64,{{ $label['barcode_base64'] }}" alt="barcode">
          <div class="product-name">{{ $label['name'] }}</div>
        </div>
      @endforeach
    </div>
  </div>
</body>
</html>
