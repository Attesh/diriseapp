<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generated Barcodes</title>
    <style>
        /* Barcode container styling */
        .barcode-container {
            display: inline-block;
            text-align: center;
            margin: 10px;
        }
        img {
            width: 200px; /* Adjust the size as needed */
        }

        /* Position barcode image at the top */
        .barcode-image {
            display: block;
            margin-bottom: 10px; 
            margin-left:10px;

        }

        /* Print-specific styles */
        @media print {
    body {
        margin: 40px; /* More space from the edges */
        padding: 20px; /* Ensures elements don’t stick to edges */
    }
    
    #printableDiv {
        display: flex;
        flex-wrap: wrap;
        gap: 40px; /* More spacing between items */
        justify-content: flex-start; /* Aligns items to the left */
        padding-left: 50px; /* Moves everything slightly to the right */
    }
    
    .barcode-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        width: calc(50% - 40px); /* Adjust width to prevent tight packing */
        page-break-inside: avoid;
        padding: 10px; /* Adds some space around the barcode */
        border: 1px solid #ddd; /* Light border to separate items */
    }

    .barcode-image {
        width: 20px !important;
        height: 20px !important;
        margin-bottom: 10px;
        margin-top: 10px;
    }
}
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <h1>Generated Barcodes</h1>
    <button onclick="printDiv()">Print Barcodes</button> <div id="printableDiv">
        @foreach ($barcodes as $barcode)
            <div class="barcode-container">
                <img src="{{ uploaded_asset($barcode['product']->shop->logo)}}" alt="Image" class="barcode-image">
                <img src="data:image/png;base64,{{ $barcode['image'] }}" alt="Barcode">
                <div>{{ $barcode['number'] }}</div> </div>
        @endforeach
    </div>

    <script>
        function printDiv() {
            // Get the content of the div
            const divContent = document.getElementById("printableDiv").innerHTML;

            // Open a new window
            const printWindow = window.open("", "", "width=800,height=600");

            // Write content to the new window
            printWindow.document.write(`
                <html>
                    <head>
                        <title>Print Preview</title>
                        <style>
                            body { display: flex; flex-wrap: wrap; gap: 20px; margin: 0; }
                            .barcode-container {
                                width: calc(50% - 20px);
                                text-align: center;
                                page-break-inside: avoid;
                                margin: 0;
                            }
                            .barcode-container img { width: 200px; }
      .barcode-image {
        margin-bottom: 10px;
        margin-top: 20px;
    }
                        </style>
                    </head>
                    <body>
                        ${divContent}
                    </body>
                </html>
            `);

            // Close the document to finish writing to it
            printWindow.document.close();

            // Wait for the content to load, then print
            printWindow.onload = () => {
                printWindow.print();
                printWindow.close();
            };
        }
    </script>
</body>
</html>