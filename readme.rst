==========
Hyperfocus
==========

It is common nowadays for web applications to have both a user-facing interface, as well as an API for machine-to-machine 
communication. The needs of these two interfaces, however, are not entirely different. Often we want the same tasks to 
be doable via both interfaces. This begs the question, why have two separate interfaces at all?

There are many methodologies to solve this problem. For example, some choose to have only the API interface, and have a
scripted frontend which runs entirely client-side and interacts with this API. Personally, I find this overly complex for
most user cases.

There are also methods like the `Domain-Driven Design <https://en.wikipedia.org/wiki/Domain-driven_design>`_ or the 
`Action-Domain-Responder <https://en.wikipedia.org/wiki/Action%E2%80%93domain%E2%80%93responder>`_ architecture. While
I actually agree with the logic of keeping domain logic separate from controller/view code, I also find that when leaving
the theoretical world and entering the practical, you simply *can't* push all logic into the domain unless you love
boilerplate or heavy abstractions. I don't love those things.

Inspired by the book `Hypermedia Systems <https://hypermedia.systems/>`_ this project aims to provide a different approach.
We ask a simple question: why not allow controllers to have more than one view? We have have a JSON view and an HTML view
over the same data, using the same underlying controller, but merely presenting it differently based on the type of client:
man or machine. I feel this approach could make it easy to provide both a hypermedia-focused UI *and* a largely 
self-documenting API at the same time.

This could perhaps be called a framework, though if so it is a fairly modular and unopinionated one. You'll bring your own
router, your own template engine, your own JSON serialization framework. In reality, this project does one thing: it aims
to allow you to easily create a system of multi-view controllers for use in another lightweight and unopinionated framework, 
such as `Slim <https://www.slimframework.com/>`_. We're just providing some glue.

Having the same controller with multiple views has real advantages:

* Less duplication of code: you only implement the logic in one place.
* Easy for API consumers to experiment: they can see how the API works just by inspecting the application in the browser.
  API tools like Postman not required!
* APIs become more self-documenting: *actual* REST.
* Full equivalence between what a machine can do and what a human can do: there will never be things that can only be 
  done in API, or only in the UI, unless you explicitly make it that way.
* Reduces the need to browser automation tests: the JSON API is running the same code, so you can just test the JSON API
  for actual functionality.
* Reduced surface area for security vulnerabilities.

We do have to be honest about one real disadvantage though: your UI and your API (intentionally!) become very tightly 
coupled. This forces us to consider backward/forward compatibility and/or versioning in what we might normally think of
as "just UI code". 

However, I'm honestly of the mindset that having those things in mind for UI code has value anyway, so I consider it a 
worthwhile tradeoff.

~~~~~~~~~~~~~~
The Controller
~~~~~~~~~~~~~~

The begin with, you'll want to extend the `Controller` class to create your application's base controller. While important
as a way to glue your various pieces together, I'll defer discussing how this is done for now, and focus on your individual
controllers themselves. Typically, they will end up looking something like this:

.. code-block:: php

    class SomeController extends YourBaseController{
        // The `process` function is the common business logic controller.
        protected function process(){
            // The `$request` object is a basic PSR7 `RequestInterface`. Use it to get request data
            $body = $this->request->getParsedBody();
            // The `$resource`` object contains user-facing data
            $this->resource->data = [
                'property1'=>'stuff',
                'property2'=>2,
            ];
            // While you can if needed for practicality, you generally shouldn't touch the `$response` object here.
        }

        // Use this function to use the `$resource` to populate the `$response` for HTML requests
        protected function renderHtml(){
            $this->setBody(render_template($this->resource));
            return $this->response;
        }

        // Use this function to use the `$resource` to populate the `$response` for JSON requests
        protected function renderJson(){
            $this->setBody(json_encode($this->resource));
            return $this->response;
        }
    }

In practice, your controllers will probably be a little higher-level than what is shown above, as there are numerous 
mixins providing integrations with external tools, such as Twig for HTML rendering. However, the above does a good 
job showing conceptually what happens. When the controller is called, Hyperfocus will first call ``process()`` to act
on the business logic, then defer to the appropriate render method based on the HTTP `Accept` header.

~~~~~~~~~
Resources
~~~~~~~~~

Consistent with `HATEOAS <https://en.wikipedia.org/wiki/HATEOAS>`_ principles, resource objects are more than just data. 
They also specify:

* A URI which is the ID of the resource. Usually this is is the same as the main canonical URL that is used to fetch it.
* A URI which is the type of the resource. There is no requirement for this URI to actually point to anything, but if it 
  does it will usually be a schema or description of the data structure.
* A collection of URLs pointing to related resources and actions which can be taken on the current resource.

An important thing to remember is URIs are central to this system. URIs are IDs, types, relational keys, action names, 
and more. While you might use other identifiers for these things internally, and those identifiers might even be 
components of these URIs, it is the URIs that are present when the resource is rendered, not the internal identifiers.
This is intuitive when rendering to HTML, as this is how HTML has always worked: hyperlinks, form actions, and so forth.
It may be less intuitive when rendering to JSON simply because it's not the way most JSON APIs are built, but if you
consider it from the perspective of your HTML and JSON merely being alternate representations of the same resource 
rather than entirely separate things, it will begin to make more sense. Though the way the information is presented will
differ, both ultimately contain all the same things.

I recommend reading at least the first three chapters of `Hypermedia Systems <https://hypermedia.systems/book/contents/>`_
if the rationale behind this choice seems odd. My goal here is to focus on the practical application rather than 
pontificating on the theoretical though.

------------
Action Links
------------

Of particular importance to point out how actions are handled. You will be aware that, in GUI applications, buttons or 
links will be either disabled or missing entirely for actions which cannot actually be performed. Remember that in a 
hypermedia system these action links are *part of* the resource. It seems intuitive in HTML to simply omit links for 
actions that cannot actually be taken, and this same principle should be applied to the JSON representation!

It is important to note that this pushes these checks outside the view layer where you may be accustomed to doing them, 
and into the controller layer. For example:

.. code-block:: php

    class SomeController extends YourBaseController{
        protected function process(){
            ...
            if (user_has_edit_permission() && !object_is_read_only($object)){
                $this->addResourceLink('edit', generate_edit_url());
            }
            ...
        }

        ...
    }

This adds the edit link to ``$resource->links``. Then, instead of the HTML template checking the permissions and object 
state again, it simply checks if the link is present in the resource. Likewise, the edit link is either included or 
excluded when you render the JSON.

While you're welcome to follow an existing JSON-based hypertext spec for your resources, such as HAL, JSON-LD, or 
others if you wish, Hyperfocus uses takes a simpler approach. We really just want to return "normal" JSON, but merely 
uplift it by including links and using URIs as identifiers. Some of these other JSON hypertexts simply add complexity
without tangible practical benefits. The goal of Hyperfocus isn't to be dogmatic about HATEOAS, it's merely to embrace 
it for real practicality.

~~~~~~~~~~~~~~~
Getting Started
~~~~~~~~~~~~~~~

We discussed a base controller earlier. This is an example of a base controller that takes advantage of some of our
mixins to work with the Slim framework and Twig template engine. With these mixins and other functions, in practically
you don't actually need to implement functions like ``renderHtml`` or ``renderJson`` in individual controllers.

.. code-block:: php

    abstract class BaseController extends DMJohnson\Hyperfocus\Controller{
        // This mixin makes your controller callable with the signature expected by Slim
        use DMJohnson\Hyperfocus\Mixins\SlimForRouting;
        // This mixin implements HTML rendering using Twig and Slim TwigView
        use DMJohnson\Hyperfocus\Mixins\SlimTwigViewForHtmlRendering;
        // This mixin specifies to use Guzzle as the PSR7 implementation
        use DMJohnson\Hyperfocus\Mixins\GuzzleForPsr7;
        // This mixin implements automatic JSON encoding for resources using a bespoke format
        use DMJohnson\Hyperfocus\Mixins\BasicJson;

        // These function are used to automatically route to the appropriate Twig templates
        protected function getTemplateName(){
            // You can define this however you like--for example, we can base it on the controller class
            return str_replace('\\', '/', get_class()).'.twig';
        }
        protected function getErrorTemplateName(int $statusCode){
            // You can also define the template that will be used for errors
            if ($statusCode == 404) return 'error-404.twig';
            return 'error.twig';
        }
    }

Since these mixins provide the other necessary function, your actual controllers should now only need to define ``process()``.

~~~~~~~~~~~~~~~~~~~~~~
Supported Integrations
~~~~~~~~~~~~~~~~~~~~~~

While Hyperfocus should be easy to integrate with many libraries and frameworks, or even in framework-free code, some 
pre-existing implementations exist for a few tools. 

Supported integrations for routing / request handling are:

* Slim Framework (Recommended)
* Any PSR-15 Request Handler compatible framework
* Generic code for standalone router libraries

Be aware though that large, more opinionated, feature-rich frameworks like Symfony are not a good design fit for 
Hyperfocus. Hyperfocus is a better match for relatively lightweight and unopinionated tools.

Supported integrations for HTML rendering are:

* Twig (Recommended)
* Plain PHP

Currently only Hyperfocus's bespoke JSON format is supported, but it's easy to override the ``renderJson`` method to 
use your own format.