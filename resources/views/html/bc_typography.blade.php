<!DOCTYPE html>
<html lang="en">

<head>

    @include('html.layouts.head')
    @include('html.layouts.head-bottom-link')

</head>

@include('html.layouts.main')

<!-- [ Main Content ] start -->
<div class="pcoded-main-container">
    <div class="pcoded-wrapper">
        <div class="pcoded-content">
            <div class="pcoded-inner-content">
                <!-- [ breadcrumb ] start -->
                <div class="page-header">
                    <div class="page-block">
                        <div class="row align-items-center">
                            <div class="col-md-12">
                                <div class="page-header-title">
                                    <h5 class="m-b-10">Typography</h5>
                                </div>
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('index') }}"><i class="feather icon-home"></i></a></li>
                                    <li class="breadcrumb-item"><a href="#!">Basic Components</a></li>
                                    <li class="breadcrumb-item"><a href="#!">Typography</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- [ breadcrumb ] end -->
                <div class="main-body">
                    <div class="page-wrapper">
                        <!-- [ Main Content ] start -->
                        <div class="row">
                            <!-- [ Typography ] start -->
                            <div class="col-sm-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Headings</h5>
                                    </div>
                                    <div class="card-body">
                                        <h1 class="mb-3">This is a Heading 1</h1>
                                        <h2 class="mb-3">This is a Heading 2</h2>
                                        <h3 class="mb-3">This is a Heading 3</h3>
                                        <h4 class="mb-3">This is a Heading 4</h4>
                                        <h5 class="mb-3">This is a Heading 5</h5>
                                        <h6 class="mb-3">This is a Heading 6</h6>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Display Headings</h5>
                                    </div>
                                    <div class="card-body">
                                        <h1 class="display-1">Display 1</h1>
                                        <h1 class="display-2">Display 2</h1>
                                        <h1 class="display-3">Display 3</h1>
                                        <h1 class="display-4">Display 4</h1>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Inline Text Elements</h5>
                                    </div>
                                    <div class="card-body text-light">
                                        <p class="lead m-t-0 text-light">Your title goes here</p>
                                        You can use the mark tag to
                                        <mark>highlight</mark> text.
                                        <br>
                                        <del class="text-light">This line of text is meant to be treated as deleted text.</del>
                                        <br>
                                        <ins class="text-light">This line of text is meant to be treated as an addition to the document.</ins>
                                        <br>
                                        <strong class="text-light">rendered as bold text</strong>
                                        <br>
                                        <em class="text-light">rendered as italicized text</em>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Contextual Text Colors</h5>
                                    </div>
                                    <div class="card-body">
                                        <p class="text-muted mb-1">
                                            Fusce dapibus, tellus ac cursus commodo, tortor mauris nibh.
                                        </p>
                                        <p class="text-primary mb-1">
                                            Nullam id dolor id nibh ultricies vehicula ut id elit.
                                        </p>
                                        <p class="text-success mb-1">
                                            Duis mollis, est non commodo luctus, nisi erat porttitor ligula.
                                        </p>
                                        <p class="text-info mb-1">
                                            Maecenas sed diam eget risus varius blandit sit amet non magna.
                                        </p>
                                        <p class="text-warning mb-1">
                                            Etiam porta sem malesuada magna mollis euismod.
                                        </p>
                                        <p class="text-danger mb-1">
                                            Donec ullamcorper nulla non metus auctor fringilla.
                                        </p>
                                        <p class="text-dark mb-1">
                                            Nullam id dolor id nibh ultricies vehicula ut id elit.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Unordered</h5>
                                    </div>
                                    <div class="card-body">
                                        <ul>
                                            <li class="text-light">Lorem ipsum dolor sit amet</li>
                                            <li class="text-light">Consectetur adipiscing elit</li>
                                            <li class="text-light">Integer molestie lorem at massa</li>
                                            <li class="text-light">Facilisis in pretium nisl aliquet</li>
                                            <li class="text-light">Nulla volutpat aliquam velit
                                                <ul>
                                                    <li class="text-light">Phasellus iaculis neque</li>
                                                    <li class="text-light">Purus sodales ultricies</li>
                                                    <li class="text-light">Vestibulum laoreet porttitor sem</li>
                                                    <li class="text-light">Ac tristique libero volutpat at</li>
                                                </ul>
                                            </li>
                                            <li class="text-light">Faucibus porta lacus fringilla vel</li>
                                            <li class="text-light">Aenean sit amet erat nunc</li>
                                            <li class="text-light">Eget porttitor lorem</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Ordered</h5>
                                    </div>
                                    <div class="card-body">
                                        <ol>
                                            <li class="text-light">Lorem ipsum dolor sit amet</li>
                                            <li class="text-light">Consectetur adipiscing elit</li>
                                            <li class="text-light">Integer molestie lorem at massa</li>
                                            <li class="text-light">Facilisis in pretium nisl aliquet</li>
                                            <li class="text-light">Nulla volutpat aliquam velit
                                                <ul>
                                                    <li class="text-light">Phasellus iaculis neque</li>
                                                    <li class="text-light">Purus sodales ultricies</li>
                                                    <li class="text-light">Vestibulum laoreet porttitor sem</li>
                                                    <li class="text-light">Ac tristique libero volutpat at</li>
                                                </ul>
                                            </li>
                                            <li class="text-light">Faucibus porta lacus fringilla vel</li>
                                            <li class="text-light">Aenean sit amet erat nunc</li>
                                            <li class="text-light">Eget porttitor lorem</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 col-lg-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Unstyled</h5>
                                    </div>
                                    <div class="card-body">
                                        <ul class="list-unstyled">
                                            <li class="text-light">Lorem ipsum dolor sit amet</li>
                                            <li class="text-light">Integer molestie lorem at massa
                                                <ul>
                                                    <li class="text-light">Phasellus iaculis neque</li>
                                                </ul>
                                            </li>
                                            <li class="text-light">Faucibus porta lacus fringilla vel</li>
                                            <li class="text-light">Eget porttitor lorem</li>
                                        </ul>
                                        <h5>Inline</h5>
                                        <hr>
                                        <ul class="list-inline m-b-0">
                                            <li class="list-inline-item text-light">Lorem ipsum</li>
                                            <li class="list-inline-item text-light">Phasellus iaculis</li>
                                            <li class="list-inline-item text-light">Nulla volutpat</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Blockquotes</h5>
                                    </div>
                                    <div class="card-body">
                                        <p class="text-muted m-b-30">
                                            Your awesome text goes here.
                                        </p>
                                        <blockquote class="blockquote">
                                            <p class="mb-2 text-light">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer posuere erat a ante.</p>
                                            <footer class="blockquote-footer">Someone famous in <cite title="Source Title">Source Title</cite></footer>
                                        </blockquote>
                                        <p class="text-muted m-b-15 m-t-20">
                                            Add <code>.text-end</code> for a blockquote with right-aligned content.
                                        </p>
                                        <blockquote class="blockquote text-end">
                                            <p class="mb-2  text-light">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer posuere erat a ante.</p>
                                            <footer class="blockquote-footer">Someone famous in <cite title="Source Title">Source Title</cite></footer>
                                        </blockquote>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Horizontal Description</h5>
                                    </div>
                                    <div class="card-body">
                                        <dl class="dl-horizontal row">
                                            <dt class="col-sm-3  text-light">Description lists</dt>
                                            <dd class="col-sm-9  text-light">A description list is perfect for defining terms.</dd>

                                            <dt class="col-sm-3  text-light">Euismod</dt>
                                            <dd class="col-sm-9  text-light">Vestibulum id ligula porta felis euismod semper eget lacinia odio sem nec elit.</dd>
                                            <dd class="col-sm-9  text-light">Donec id elit non mi porta gravida at eget metus.</dd>

                                            <dt class="col-sm-3  text-light">Malesuada porta</dt>
                                            <dd class="col-sm-9  text-light">Etiam porta sem malesuada magna mollis euismod.</dd>

                                            <dt class="col-sm-3 text-truncate  text-light">Truncated term is truncated</dt>
                                            <dd class="col-sm-9  text-light">Fusce dapibus, tellus ac cursus commodo, tortor mauris condimentum nibh, ut fermentum massa justo sit amet risus.</dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                            <!-- [ Typography ] end -->
                        </div>
                        <!-- [ Main Content ] end -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- [ Main Content ] end -->

@include('html.layouts.footer')

</body>

</html>
