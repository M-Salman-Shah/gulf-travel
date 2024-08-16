<section id="footer-section">
    <div>
        <!-- Add the following lines to the head section of your HTML file -->
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
        <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
        <script src="https://abc.stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
        <style>
            .accordion .card-header {
                background-color: #f7f7f7;
                border: none;
                padding: 0;
            }

            .accordion .card-header button {
                font-size: 1.25rem;
                font-weight: bold;
                color: #333;
                text-align: left;
                padding: 1rem;
                width: 100%;
            }

            .accordion .card-header button:focus {
                outline: none;
                box-shadow: none;
            }

            .accordion .card-header button:before {
                content: '+';
                display: inline-block;
                margin-right: 1rem;
                transition: transform 0.3s ease-in-out;
            }

            .accordion .card-header button:not(.collapsed):before {
                content: '-';
                transform: rotate(180deg);
            }

            .accordion .card-body {
                border: none;
                padding: 1rem;
                color: #666;
            }

        </style>
    </div>
    <div class="container">
        <h2>Frequently Asked Questions</h2>
        <div class="accordion" id="faqAccordion">
            <div class="card">
                <div class="card-header" id="headingOne">
                    <h5 class="mb-0">
                        <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            Question 1
                        </button>
                    </h5>
                </div>
                <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#faqAccordion">
                    <div class="card-body">
                        Answer to question 1
                    </div>
                </div>
            </div>
            <!-- Repeat the card structure for each FAQ question -->
        </div>
    </div>

</section>

