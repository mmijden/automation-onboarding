<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>Laravel API Documentation</title>

    <link href="https://fonts.googleapis.com/css?family=Open+Sans&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.style.css") }}" media="screen">
    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.print.css") }}" media="print">

    <script src="https://cdn.jsdelivr.net/npm/lodash@4.17.10/lodash.min.js"></script>

    <link rel="stylesheet"
          href="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/styles/obsidian.min.css">
    <script src="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/highlight.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jets/0.14.1/jets.min.js"></script>

    <style id="language-style">
        /* starts out as display none and is replaced with js later  */
                    body .content .bash-example code { display: none; }
                    body .content .javascript-example code { display: none; }
            </style>

    <script>
        var tryItOutBaseUrl = "http://localhost:8000";
        var useCsrf = Boolean();
        var csrfUrl = "/sanctum/csrf-cookie";
    </script>
    <script src="{{ asset("/vendor/scribe/js/tryitout-5.6.0.js") }}"></script>

    <script src="{{ asset("/vendor/scribe/js/theme-default-5.6.0.js") }}"></script>

</head>

<body data-languages="[&quot;bash&quot;,&quot;javascript&quot;]">

<a href="#" id="nav-button">
    <span>
        MENU
        <img src="{{ asset("/vendor/scribe/images/navbar.png") }}" alt="navbar-image"/>
    </span>
</a>
<div class="tocify-wrapper">
    
            <div class="lang-selector">
                                            <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                            <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                    </div>
    
    <div class="search">
        <input type="text" class="search" id="input-search" placeholder="Search">
    </div>

    <div id="toc">
                    <ul id="tocify-header-introduction" class="tocify-header">
                <li class="tocify-item level-1" data-unique="introduction">
                    <a href="#introduction">Introduction</a>
                </li>
                            </ul>
                    <ul id="tocify-header-authenticating-requests" class="tocify-header">
                <li class="tocify-item level-1" data-unique="authenticating-requests">
                    <a href="#authenticating-requests">Authenticating requests</a>
                </li>
                            </ul>
                    <ul id="tocify-header-endpoints" class="tocify-header">
                <li class="tocify-item level-1" data-unique="endpoints">
                    <a href="#endpoints">Endpoints</a>
                </li>
                                    <ul id="tocify-subheader-endpoints" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="endpoints-POSTbulk">
                                <a href="#endpoints-POSTbulk">POST bulk</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTsubmit_niet_managed">
                                <a href="#endpoints-POSTsubmit_niet_managed">POST submit_niet_managed</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETsubmit_niet_managed">
                                <a href="#endpoints-GETsubmit_niet_managed">GET submit_niet_managed</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTsubmit_managed">
                                <a href="#endpoints-POSTsubmit_managed">POST submit_managed</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTsubmit_secure_connected">
                                <a href="#endpoints-POSTsubmit_secure_connected">POST submit_secure_connected</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTsla-updaten">
                                <a href="#endpoints-POSTsla-updaten">POST sla-updaten</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTtenant-api-client-create">
                                <a href="#endpoints-POSTtenant-api-client-create">POST tenant-api-client-create</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETgreenlake_workspaces">
                                <a href="#endpoints-GETgreenlake_workspaces">GET greenlake_workspaces</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETlatest_workspace_match">
                                <a href="#endpoints-GETlatest_workspace_match">GET latest_workspace_match</a>
                            </li>
                                                                        </ul>
                            </ul>
            </div>

    <ul class="toc-footer" id="toc-footer">
                    <li style="padding-bottom: 5px;"><a href="{{ route("scribe.postman") }}">View Postman collection</a></li>
                            <li style="padding-bottom: 5px;"><a href="{{ route("scribe.openapi") }}">View OpenAPI spec</a></li>
                <li><a href="http://github.com/knuckleswtf/scribe">Documentation powered by Scribe ✍</a></li>
    </ul>

    <ul class="toc-footer" id="last-updated">
        <li>Last updated: December 4, 2025</li>
    </ul>
</div>

<div class="page-wrapper">
    <div class="dark-box"></div>
    <div class="content">
        <h1 id="introduction">Introduction</h1>
<aside>
    <strong>Base URL</strong>: <code>http://localhost:8000</code>
</aside>
<pre><code>This documentation aims to provide all the information you need to work with our API.

&lt;aside&gt;As you scroll, you'll see code examples for working with the API in different programming languages in the dark area to the right (or as part of the content on mobile).
You can switch the language used with the tabs at the top right (or from the nav menu at the top left on mobile).&lt;/aside&gt;</code></pre>

        <h1 id="authenticating-requests">Authenticating requests</h1>
<p>This API is not authenticated.</p>

        <h1 id="endpoints">Endpoints</h1>

    

                                <h2 id="endpoints-POSTbulk">POST bulk</h2>

<p>
</p>



<span id="example-requests-POSTbulk">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/bulk" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/bulk"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTbulk">
            <blockquote>
            <p>Example response (400):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
set-cookie: laravel-session=eyJpdiI6IllTaVhiTm9VV0ZreloxTm1ReWQ0cFE9PSIsInZhbHVlIjoiVUFHRnR6Nk5mRE5udWdOYkExdUh5R2xJM3JUemNVVHF2QWUrUkMzaHpiNGFuanBVaWZPZG4yTkxVVHlHd1hGMEpaZlJVL0RGQ2pQUlpuaVBJTGN4SkhIUk9yT0pYQ1J6SitwdGhadDRGLzBSOTVzbmE2Yk5Ldlg2bnV1K09Ib3kiLCJtYWMiOiIzZTk3MDYzMWU1OWVlMDRjNDI4YjNjZGIzM2M0ODNiZTA5MzhkZTAyMGNlNWJjMzQ3MDdmNzEwNWU4ODdlZDk3IiwidGFnIjoiIn0%3D; expires=Thu, 04 Dec 2025 13:02:08 GMT; Max-Age=7200; path=/; httponly; samesite=lax
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">Geen bestand ontvangen.</code>
 </pre>
    </span>
<span id="execution-results-POSTbulk" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTbulk"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTbulk"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTbulk" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTbulk">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTbulk" data-method="POST"
      data-path="bulk"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTbulk', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTbulk"
                    onclick="tryItOut('POSTbulk');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTbulk"
                    onclick="cancelTryOut('POSTbulk');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTbulk"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>bulk</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTbulk"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTbulk"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-POSTsubmit_niet_managed">POST submit_niet_managed</h2>

<p>
</p>



<span id="example-requests-POSTsubmit_niet_managed">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/submit_niet_managed" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/submit_niet_managed"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTsubmit_niet_managed">
            <blockquote>
            <p>Example response (201):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
set-cookie: laravel-session=eyJpdiI6Ik5wamZxQ1gzNUNBN1lUYTltUUFyMlE9PSIsInZhbHVlIjoidmpSQ25tcDNjbmpyUlR6WkpGcmVOTVI4QTIyNis3cHdac1oyQzQveEp3QVk3OXFkWnNoTnEycEZ0a2lBY2JjeEdKUWxJSVl3K044R2p0R1B1blFJRDVIK1ZRbmZrQWxyaXp4UWxDTWVPVlhrbkRVY2YyTGVBaTBRcmZqNVpQR2wiLCJtYWMiOiJiODQ5NmQwZjVhYzkzYzY0YjYwMTU1MzU4YzBjNDE1MjNjNDdkZDkxMWM4NDY4YzRmYzRhYzYyMDUyZjI2OWYyIiwidGFnIjoiIn0%3D; expires=Thu, 04 Dec 2025 13:02:09 GMT; Max-Age=7200; path=/; httponly; samesite=lax
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;status&quot;: &quot;stored&quot;,
    &quot;summary&quot;: {
        &quot;greenlake&quot;: {
            &quot;success&quot;: true,
            &quot;code&quot;: 412,
            &quot;error&quot;: null,
            &quot;skipped&quot;: false,
            &quot;note&quot;: &quot;Bestaat al, hergebruikt.&quot;
        },
        &quot;workspaceCredentials&quot;: {
            &quot;success&quot;: false,
            &quot;code&quot;: 0,
            &quot;error&quot;: &quot;Geen workspace match, credentials niet aangemaakt.&quot;,
            &quot;skipped&quot;: false,
            &quot;note&quot;: &quot;Geen workspace match, credentials niet aangemaakt.&quot;
        },
        &quot;workspaceToken&quot;: {
            &quot;success&quot;: false,
            &quot;code&quot;: 0,
            &quot;error&quot;: &quot;Geen workspace match, token niet aangevraagd.&quot;,
            &quot;skipped&quot;: false,
            &quot;note&quot;: &quot;Geen workspace match, token niet aangevraagd.&quot;
        },
        &quot;workspaceUser&quot;: {
            &quot;success&quot;: false,
            &quot;code&quot;: 0,
            &quot;error&quot;: &quot;Geen workspace match, gebruiker niet aangemaakt.&quot;,
            &quot;skipped&quot;: false,
            &quot;note&quot;: &quot;Geen workspace match, gebruiker niet aangemaakt.&quot;
        },
        &quot;subscription&quot;: {
            &quot;success&quot;: false,
            &quot;code&quot;: 0,
            &quot;error&quot;: &quot;Geen workspace match, subscription niet aangemaakt.&quot;,
            &quot;skipped&quot;: false,
            &quot;note&quot;: &quot;Geen workspace match, subscription niet aangemaakt.&quot;
        },
        &quot;centralProvision&quot;: {
            &quot;success&quot;: false,
            &quot;code&quot;: 0,
            &quot;error&quot;: &quot;Geen workspace match, Aruba Central niet uitgerold.&quot;,
            &quot;skipped&quot;: false,
            &quot;note&quot;: &quot;Geen workspace match, Aruba Central niet uitgerold.&quot;
        }
    }
}</code>
 </pre>
    </span>
<span id="execution-results-POSTsubmit_niet_managed" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTsubmit_niet_managed"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTsubmit_niet_managed"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTsubmit_niet_managed" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTsubmit_niet_managed">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTsubmit_niet_managed" data-method="POST"
      data-path="submit_niet_managed"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTsubmit_niet_managed', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTsubmit_niet_managed"
                    onclick="tryItOut('POSTsubmit_niet_managed');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTsubmit_niet_managed"
                    onclick="cancelTryOut('POSTsubmit_niet_managed');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTsubmit_niet_managed"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>submit_niet_managed</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTsubmit_niet_managed"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTsubmit_niet_managed"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETsubmit_niet_managed">GET submit_niet_managed</h2>

<p>
</p>



<span id="example-requests-GETsubmit_niet_managed">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/submit_niet_managed" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/submit_niet_managed"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETsubmit_niet_managed">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
set-cookie: XSRF-TOKEN=eyJpdiI6Ik5xS0JycFoyOEF2cmhJaVNCcWlCUkE9PSIsInZhbHVlIjoiRUlKN0NKeFIxQXlBdVlFc0VqUy9xQjl0ZEp6NHRaUFdKYTFFL0hYMHdhZ3hBU2NncVFVK295c0FUcm44a2hldm1YKzNrTW93MUtKMXNTMDVEamVocW1hRkcrRXhLMU52akZobm5jbGJkNk94UlM4N0F6dHZnQUVDVUJnb3V4K3EiLCJtYWMiOiJjMTExOTE0ZmJhNjlhMDE4NzJkODE3MGU1MjgxNDFkZjI1YWFiZTI2MzI5NDczZTZkZDIwMDVlYjM3NGUwMGQ1IiwidGFnIjoiIn0%3D; expires=Thu, 04 Dec 2025 13:02:09 GMT; Max-Age=7200; path=/; samesite=lax; laravel-session=eyJpdiI6IkZJY0NBYlJ2ODNpR3ZjSVR5ZkZUWnc9PSIsInZhbHVlIjoiUlBDNXlRYjVZeXpqeVpIOHozTHRiRTgzUEhwcXdXUE5WNFZqcVAyOWJvbHk1NkpWL1Q4RFRRN0txWm8wRXJrWlZZWlhzNkhoSTFZdDhSby9RbkRHK1NHNE5JTGRBWVFxQzhHWUVrN0tRd0hMKytLVEk0RFBXOXdGM3BPdFFaTlQiLCJtYWMiOiIxYzZmZGRiYTI5NzIyMWRkNGUzY2NmYjQzNjkyNjkzYjA3ZGE3YzE1NzRkOGUxMWYzZGNhOTgzOTNiMTAxMGEyIiwidGFnIjoiIn0%3D; expires=Thu, 04 Dec 2025 13:02:09 GMT; Max-Age=7200; path=/; httponly; samesite=lax
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">[
    {
        &quot;Bedrijfsnaam&quot;: &quot;cab-12&quot;,
        &quot;land&quot;: &quot;NL&quot;,
        &quot;Straat_huisnummer&quot;: &quot;beukelaan 10&quot;,
        &quot;Plaatsnaam&quot;: &quot;Best&quot;,
        &quot;Provincie&quot;: &quot;Noord-Brabant&quot;,
        &quot;Postcode&quot;: &quot;5688 JX&quot;,
        &quot;licentiecode&quot;: &quot;5755888&quot;,
        &quot;Greenlake_gebruiker&quot;: &quot;mike@vdmijden.nl&quot;
    },
    {
        &quot;Bedrijfsnaam&quot;: &quot;cab-12&quot;,
        &quot;land&quot;: &quot;NL&quot;,
        &quot;Straat_huisnummer&quot;: &quot;beukelaan 10&quot;,
        &quot;Plaatsnaam&quot;: &quot;Best&quot;,
        &quot;Provincie&quot;: &quot;Noord-Brabant&quot;,
        &quot;Postcode&quot;: &quot;5688 JX&quot;,
        &quot;licentiecode&quot;: &quot;5755888&quot;,
        &quot;Greenlake_gebruiker&quot;: &quot;mike@vdmijden.nl&quot;
    },
    {
        &quot;Bedrijfsnaam&quot;: &quot;cab-12&quot;,
        &quot;land&quot;: &quot;NL&quot;,
        &quot;Straat_huisnummer&quot;: &quot;beukelaan 10&quot;,
        &quot;Plaatsnaam&quot;: &quot;Best&quot;,
        &quot;Provincie&quot;: &quot;Noord-Brabant&quot;,
        &quot;Postcode&quot;: &quot;5688 JX&quot;,
        &quot;licentiecode&quot;: &quot;5755888&quot;,
        &quot;Greenlake_gebruiker&quot;: &quot;mike@vdmijden.nl&quot;
    },
    {
        &quot;Bedrijfsnaam&quot;: &quot;bca-21&quot;,
        &quot;land&quot;: &quot;NL&quot;,
        &quot;Straat_huisnummer&quot;: &quot;beukelaan 10&quot;,
        &quot;Plaatsnaam&quot;: &quot;Best&quot;,
        &quot;Provincie&quot;: &quot;Noord-Brabant&quot;,
        &quot;Postcode&quot;: &quot;5688 JX&quot;,
        &quot;licentiecode&quot;: &quot;5755888&quot;,
        &quot;Greenlake_gebruiker&quot;: &quot;mike@vdmijden.nl&quot;
    },
    {
        &quot;Bedrijfsnaam&quot;: &quot;caz-14&quot;,
        &quot;Land&quot;: &quot;NL&quot;,
        &quot;Straat_huisnummer&quot;: &quot;beukelaan 3&quot;,
        &quot;Plaatsnaam&quot;: &quot;Best&quot;,
        &quot;Provincie&quot;: &quot;Noord-brabant&quot;,
        &quot;Postcode&quot;: &quot;5858 jx&quot;,
        &quot;licentiecode&quot;: &quot;4747477&quot;,
        &quot;Greenlake_gebruiker&quot;: &quot;mike@vdmijden.nl&quot;,
        &quot;ArubaCentral&quot;: &quot;ja&quot;,
        &quot;onboarden_extra&quot;: [
            &quot;ArubaCentral&quot;
        ],
        &quot;debug&quot;: 1
    },
    {
        &quot;Bedrijfsnaam&quot;: &quot;caz-14&quot;,
        &quot;Land&quot;: &quot;NL&quot;,
        &quot;Straat_huisnummer&quot;: &quot;beukelaan 3&quot;,
        &quot;Plaatsnaam&quot;: &quot;Best&quot;,
        &quot;Provincie&quot;: &quot;Noord-brabant&quot;,
        &quot;Postcode&quot;: &quot;5858 jx&quot;,
        &quot;licentiecode&quot;: &quot;4747477&quot;,
        &quot;Greenlake_gebruiker&quot;: &quot;mike@vdmijden.nl&quot;,
        &quot;ArubaCentral&quot;: &quot;ja&quot;,
        &quot;onboarden_extra&quot;: [
            &quot;ArubaCentral&quot;
        ],
        &quot;debug&quot;: 1
    },
    {
        &quot;Bedrijfsnaam&quot;: &quot;caz-15&quot;,
        &quot;Land&quot;: &quot;NL&quot;,
        &quot;Straat_huisnummer&quot;: &quot;beukelaan 3&quot;,
        &quot;Plaatsnaam&quot;: &quot;Best&quot;,
        &quot;Provincie&quot;: &quot;Noord-brabant&quot;,
        &quot;Postcode&quot;: &quot;5858 jx&quot;,
        &quot;licentiecode&quot;: &quot;4747477&quot;,
        &quot;Greenlake_gebruiker&quot;: &quot;mike@vdmijden.nl&quot;,
        &quot;ArubaCentral&quot;: &quot;ja&quot;,
        &quot;onboarden_extra&quot;: [
            &quot;ArubaCentral&quot;
        ],
        &quot;debug&quot;: 1
    },
    {
        &quot;Bedrijfsnaam&quot;: &quot;caz-15&quot;,
        &quot;Land&quot;: &quot;NL&quot;,
        &quot;Straat_huisnummer&quot;: &quot;beukelaan 3&quot;,
        &quot;Plaatsnaam&quot;: &quot;Best&quot;,
        &quot;Provincie&quot;: &quot;Noord-brabant&quot;,
        &quot;Postcode&quot;: &quot;5858 jx&quot;,
        &quot;licentiecode&quot;: &quot;4747477&quot;,
        &quot;Greenlake_gebruiker&quot;: &quot;mike@vdmijden.nl&quot;,
        &quot;ArubaCentral&quot;: &quot;ja&quot;,
        &quot;onboarden_extra&quot;: [
            &quot;ArubaCentral&quot;
        ],
        &quot;debug&quot;: 1
    },
    {
        &quot;Bedrijfsnaam&quot;: &quot;caz-15&quot;,
        &quot;Land&quot;: &quot;NL&quot;,
        &quot;Straat_huisnummer&quot;: &quot;beukelaan 3&quot;,
        &quot;Plaatsnaam&quot;: &quot;Best&quot;,
        &quot;Provincie&quot;: &quot;Noord-brabant&quot;,
        &quot;Postcode&quot;: &quot;5858 jx&quot;,
        &quot;licentiecode&quot;: &quot;4747477&quot;,
        &quot;Greenlake_gebruiker&quot;: &quot;mike@vdmijden.nl&quot;,
        &quot;ArubaCentral&quot;: &quot;ja&quot;,
        &quot;onboarden_extra&quot;: [
            &quot;ArubaCentral&quot;
        ],
        &quot;debug&quot;: 1
    },
    {
        &quot;Bedrijfsnaam&quot;: &quot;caz-15&quot;,
        &quot;Land&quot;: &quot;NL&quot;,
        &quot;Straat_huisnummer&quot;: &quot;beukelaan 3&quot;,
        &quot;Plaatsnaam&quot;: &quot;Best&quot;,
        &quot;Provincie&quot;: &quot;Noord-brabant&quot;,
        &quot;Postcode&quot;: &quot;5858 jx&quot;,
        &quot;licentiecode&quot;: &quot;4747477&quot;,
        &quot;Greenlake_gebruiker&quot;: &quot;mike@vdmijden.nl&quot;,
        &quot;ArubaCentral&quot;: &quot;ja&quot;,
        &quot;onboarden_extra&quot;: [
            &quot;ArubaCentral&quot;
        ],
        &quot;debug&quot;: 1
    },
    {
        &quot;Bedrijfsnaam&quot;: &quot;qeb-16&quot;,
        &quot;Land&quot;: &quot;NL&quot;,
        &quot;Straat_huisnummer&quot;: &quot;tesiw 3&quot;,
        &quot;Plaatsnaam&quot;: &quot;Boeis&quot;,
        &quot;Provincie&quot;: &quot;Noord-brabant&quot;,
        &quot;Postcode&quot;: &quot;4994 aa&quot;,
        &quot;licentiecode&quot;: &quot;5885885&quot;,
        &quot;Greenlake_gebruiker&quot;: &quot;mike@vdmijden.nl&quot;,
        &quot;ArubaCentral&quot;: &quot;ja&quot;,
        &quot;onboarden_extra&quot;: [
            &quot;ArubaCentral&quot;
        ],
        &quot;debug&quot;: 1
    },
    {
        &quot;Bedrijfsnaam&quot;: &quot;tiei-12&quot;,
        &quot;land&quot;: &quot;NL&quot;,
        &quot;Straat_huisnummer&quot;: &quot;biiei 10&quot;,
        &quot;Plaatsnaam&quot;: &quot;Best&quot;,
        &quot;Provincie&quot;: &quot;Noord-Brabant&quot;,
        &quot;Postcode&quot;: &quot;5898 JX&quot;,
        &quot;licentiecode&quot;: &quot;57577&quot;,
        &quot;Greenlake_gebruiker&quot;: &quot;mike@vdmijden.nl&quot;
    },
    {
        &quot;Bedrijfsnaam&quot;: &quot;gfdsgg-89&quot;,
        &quot;Land&quot;: &quot;NL&quot;,
        &quot;Straat_huisnummer&quot;: &quot;bieiwi 30&quot;,
        &quot;Plaatsnaam&quot;: &quot;Bestiwi&quot;,
        &quot;Provincie&quot;: &quot;Noord-Brabant&quot;,
        &quot;Postcode&quot;: &quot;5898 JX&quot;,
        &quot;licentiecode&quot;: &quot;885888&quot;,
        &quot;Greenlake_gebruiker&quot;: &quot;jfds@vdmijden.nl&quot;,
        &quot;ArubaCentral&quot;: &quot;ja&quot;,
        &quot;onboarden_extra&quot;: [
            &quot;Zabbix&quot;,
            &quot;ArubaCentral&quot;
        ],
        &quot;debug&quot;: 1
    },
    {
        &quot;Bedrijfsnaam&quot;: &quot;qidifjjej 30&quot;,
        &quot;Land&quot;: &quot;NL&quot;,
        &quot;Straat_huisnummer&quot;: &quot;weiii 21&quot;,
        &quot;Plaatsnaam&quot;: &quot;iwiudhh&quot;,
        &quot;Provincie&quot;: &quot;Noord-Brabant&quot;,
        &quot;Postcode&quot;: &quot;3985 JX&quot;,
        &quot;licentiecode&quot;: &quot;876678&quot;,
        &quot;Greenlake_gebruiker&quot;: &quot;widijf@vdmijden.nl&quot;,
        &quot;ArubaCentral&quot;: &quot;ja&quot;,
        &quot;onboarden_extra&quot;: [
            &quot;Zabbix&quot;,
            &quot;ArubaCentral&quot;
        ],
        &quot;debug&quot;: 1
    },
    {
        &quot;Bedrijfsnaam&quot;: &quot;tosojwjw-10&quot;,
        &quot;Land&quot;: &quot;NL&quot;,
        &quot;Straat_huisnummer&quot;: &quot;bieiwi 30&quot;,
        &quot;Plaatsnaam&quot;: &quot;Bestiwi&quot;,
        &quot;Provincie&quot;: &quot;Noord-Brabant&quot;,
        &quot;Postcode&quot;: &quot;5898 JX&quot;,
        &quot;licentiecode&quot;: &quot;885888&quot;,
        &quot;Greenlake_gebruiker&quot;: &quot;jfds@vdmijden.nl&quot;,
        &quot;ArubaCentral&quot;: &quot;ja&quot;,
        &quot;onboarden_extra&quot;: [
            &quot;Zabbix&quot;,
            &quot;ArubaCentral&quot;
        ],
        &quot;debug&quot;: 1
    },
    {
        &quot;Bedrijfsnaam&quot;: &quot;fjsjwjeh-14&quot;,
        &quot;Land&quot;: &quot;NL&quot;,
        &quot;Straat_huisnummer&quot;: &quot;weiii 21&quot;,
        &quot;Plaatsnaam&quot;: &quot;iwiudhh&quot;,
        &quot;Provincie&quot;: &quot;Noord-Brabant&quot;,
        &quot;Postcode&quot;: &quot;3985 JX&quot;,
        &quot;licentiecode&quot;: &quot;876678&quot;,
        &quot;Greenlake_gebruiker&quot;: &quot;widijf@vdmijden.nl&quot;,
        &quot;ArubaCentral&quot;: &quot;ja&quot;,
        &quot;onboarden_extra&quot;: [
            &quot;Zabbix&quot;,
            &quot;ArubaCentral&quot;
        ],
        &quot;debug&quot;: 1
    },
    {
        &quot;Bedrijfsnaam&quot;: &quot;011-Mikebv&quot;,
        &quot;land&quot;: &quot;NL&quot;,
        &quot;Straat_huisnummer&quot;: &quot;testlawi 30&quot;,
        &quot;Plaatsnaam&quot;: &quot;Best&quot;,
        &quot;Provincie&quot;: &quot;Noord-Brabant&quot;,
        &quot;Postcode&quot;: &quot;5688 JX&quot;,
        &quot;licentiecode&quot;: &quot;48488488-444-44&quot;,
        &quot;Greenlake_gebruiker&quot;: &quot;mike@vdmijden.nl&quot;
    },
    {
        &quot;Bedrijfsnaam&quot;: &quot;111-QMonkeys&quot;,
        &quot;Land&quot;: &quot;NL&quot;,
        &quot;Straat_huisnummer&quot;: &quot;Kerkhofstraat 21&quot;,
        &quot;Plaatsnaam&quot;: &quot;Valkenswaard&quot;,
        &quot;Provincie&quot;: &quot;Noord-Brabant&quot;,
        &quot;Postcode&quot;: &quot;4872 JX&quot;,
        &quot;licentiecode&quot;: &quot;5868888-6666-6666&quot;,
        &quot;Greenlake_gebruiker&quot;: &quot;test@qmonkeys.nl&quot;,
        &quot;ArubaCentral&quot;: &quot;ja&quot;,
        &quot;onboarden_extra&quot;: [
            &quot;Zabbix&quot;,
            &quot;ArubaCentral&quot;
        ],
        &quot;debug&quot;: 1
    },
    {
        &quot;Bedrijfsnaam&quot;: &quot;mikevdm-11&quot;,
        &quot;Land&quot;: &quot;NL&quot;,
        &quot;Straat_huisnummer&quot;: &quot;eiiwiw 23&quot;,
        &quot;Plaatsnaam&quot;: &quot;Wilis&quot;,
        &quot;Provincie&quot;: &quot;Noord-Brabant&quot;,
        &quot;Postcode&quot;: &quot;6884 JX&quot;,
        &quot;licentiecode&quot;: &quot;684488884-a4444&quot;,
        &quot;Greenlake_gebruiker&quot;: &quot;miesiw@vdmijden.nl&quot;,
        &quot;ArubaCentral&quot;: &quot;ja&quot;,
        &quot;onboarden_extra&quot;: [
            &quot;Zabbix&quot;,
            &quot;ArubaCentral&quot;
        ],
        &quot;debug&quot;: 1
    },
    {
        &quot;Bedrijfsnaam&quot;: &quot;mikevdm-11&quot;,
        &quot;Land&quot;: &quot;NL&quot;,
        &quot;Straat_huisnummer&quot;: &quot;eiiwiw 23&quot;,
        &quot;Plaatsnaam&quot;: &quot;Wilis&quot;,
        &quot;Provincie&quot;: &quot;Noord-Brabant&quot;,
        &quot;Postcode&quot;: &quot;6884 JX&quot;,
        &quot;licentiecode&quot;: &quot;684488884-a4444&quot;,
        &quot;Greenlake_gebruiker&quot;: &quot;miesiw@vdmijden.nl&quot;,
        &quot;ArubaCentral&quot;: &quot;ja&quot;,
        &quot;onboarden_extra&quot;: [
            &quot;Zabbix&quot;,
            &quot;ArubaCentral&quot;
        ],
        &quot;debug&quot;: 1
    },
    {
        &quot;Bedrijfsnaam&quot;: &quot;tyruyhd-11&quot;,
        &quot;Land&quot;: &quot;NL&quot;,
        &quot;Straat_huisnummer&quot;: &quot;eiiwiw 23&quot;,
        &quot;Plaatsnaam&quot;: &quot;Wilis&quot;,
        &quot;Provincie&quot;: &quot;Noord-Brabant&quot;,
        &quot;Postcode&quot;: &quot;6884 JX&quot;,
        &quot;licentiecode&quot;: &quot;684488884-a4444&quot;,
        &quot;Greenlake_gebruiker&quot;: &quot;miesiw@vdmijden.nl&quot;,
        &quot;ArubaCentral&quot;: &quot;ja&quot;,
        &quot;onboarden_extra&quot;: [
            &quot;Zabbix&quot;,
            &quot;ArubaCentral&quot;
        ],
        &quot;debug&quot;: 1
    },
    {
        &quot;Bedrijfsnaam&quot;: &quot;tyruyhd-11&quot;,
        &quot;Land&quot;: &quot;NL&quot;,
        &quot;Straat_huisnummer&quot;: &quot;eiiwiw 23&quot;,
        &quot;Plaatsnaam&quot;: &quot;Wilis&quot;,
        &quot;Provincie&quot;: &quot;Noord-Brabant&quot;,
        &quot;Postcode&quot;: &quot;6884 JX&quot;,
        &quot;licentiecode&quot;: &quot;684488884-a4444&quot;,
        &quot;Greenlake_gebruiker&quot;: &quot;miesiw@vdmijden.nl&quot;,
        &quot;ArubaCentral&quot;: &quot;ja&quot;,
        &quot;onboarden_extra&quot;: [
            &quot;Zabbix&quot;,
            &quot;ArubaCentral&quot;
        ],
        &quot;debug&quot;: 1
    },
    {
        &quot;Bedrijfsnaam&quot;: &quot;200-TESTcc&quot;,
        &quot;Land&quot;: &quot;NL&quot;,
        &quot;Straat_huisnummer&quot;: &quot;kruistraat22b&quot;,
        &quot;Plaatsnaam&quot;: &quot;volkel&quot;,
        &quot;Provincie&quot;: &quot;Noord-Brabant&quot;,
        &quot;Postcode&quot;: &quot;4545 ZZ&quot;,
        &quot;licentiecode&quot;: &quot;555555-5555-55555&quot;,
        &quot;Greenlake_gebruiker&quot;: &quot;allereerst@qmonkeys.nl&quot;,
        &quot;ArubaCentral&quot;: &quot;ja&quot;,
        &quot;onboarden_extra&quot;: [
            &quot;Zabbix&quot;,
            &quot;ArubaCentral&quot;
        ],
        &quot;debug&quot;: 1
    },
    {
        &quot;Bedrijfsnaam&quot;: &quot;200-TESTcc&quot;,
        &quot;Land&quot;: &quot;NL&quot;,
        &quot;Straat_huisnummer&quot;: &quot;kruistraat22b&quot;,
        &quot;Plaatsnaam&quot;: &quot;volkel&quot;,
        &quot;Provincie&quot;: &quot;Noord-Brabant&quot;,
        &quot;Postcode&quot;: &quot;4545 ZZ&quot;,
        &quot;licentiecode&quot;: &quot;555555-5555-55555&quot;,
        &quot;Greenlake_gebruiker&quot;: &quot;allereerst@qmonkeys.nl&quot;,
        &quot;ArubaCentral&quot;: &quot;ja&quot;,
        &quot;onboarden_extra&quot;: [
            &quot;Zabbix&quot;,
            &quot;ArubaCentral&quot;
        ],
        &quot;debug&quot;: 1
    },
    {
        &quot;Bedrijfsnaam&quot;: &quot;tyruyhd-11&quot;,
        &quot;Land&quot;: &quot;NL&quot;,
        &quot;Straat_huisnummer&quot;: &quot;eiiwiw 23&quot;,
        &quot;Plaatsnaam&quot;: &quot;Wilis&quot;,
        &quot;Provincie&quot;: &quot;Noord-Brabant&quot;,
        &quot;Postcode&quot;: &quot;6884 JX&quot;,
        &quot;licentiecode&quot;: &quot;684488884-a4444&quot;,
        &quot;Greenlake_gebruiker&quot;: &quot;miesiw@vdmijden.nl&quot;,
        &quot;ArubaCentral&quot;: &quot;ja&quot;,
        &quot;onboarden_extra&quot;: [
            &quot;Zabbix&quot;,
            &quot;ArubaCentral&quot;
        ],
        &quot;debug&quot;: 1
    },
    {
        &quot;Bedrijfsnaam&quot;: &quot;now-Ee&quot;,
        &quot;land&quot;: &quot;NL&quot;,
        &quot;Straat_huisnummer&quot;: &quot;Beukelaan 23&quot;,
        &quot;Plaatsnaam&quot;: &quot;Besiiw&quot;,
        &quot;Provincie&quot;: &quot;noord-Brabant&quot;,
        &quot;Postcode&quot;: &quot;5688 JX&quot;,
        &quot;licentiecode&quot;: &quot;88585858&quot;,
        &quot;Greenlake_gebruiker&quot;: &quot;mike@vdmijden.nl&quot;
    },
    []
]</code>
 </pre>
    </span>
<span id="execution-results-GETsubmit_niet_managed" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETsubmit_niet_managed"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETsubmit_niet_managed"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETsubmit_niet_managed" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETsubmit_niet_managed">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETsubmit_niet_managed" data-method="GET"
      data-path="submit_niet_managed"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETsubmit_niet_managed', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETsubmit_niet_managed"
                    onclick="tryItOut('GETsubmit_niet_managed');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETsubmit_niet_managed"
                    onclick="cancelTryOut('GETsubmit_niet_managed');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETsubmit_niet_managed"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>submit_niet_managed</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETsubmit_niet_managed"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETsubmit_niet_managed"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-POSTsubmit_managed">POST submit_managed</h2>

<p>
</p>



<span id="example-requests-POSTsubmit_managed">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/submit_managed" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/submit_managed"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTsubmit_managed">
            <blockquote>
            <p>Example response (201):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
set-cookie: laravel-session=eyJpdiI6IkZjN2N6ZnMzbi84Lys2VFJvZjMyRmc9PSIsInZhbHVlIjoiQ2xiVFRRQXZ1M0hwdTFKWmZkc2Znd05QdUM0K25LWVV3OStYamM2SFBSQkhXOEhpLzhZcE1zcmpGZmNnc09WS0FPeSt1OUg0K1NyUFdWT08zZld6NTgwVXp2SmZEazZNZUY4eHlnUzRjQ3M1cTE5QUVFUkgxanFuSmkyTUthbTgiLCJtYWMiOiJhM2RiYTI5NzZkNjY3MTUzZDQzMGYzMzExYjhmNzllMDVlNThjNGMxMjg2MmYxMzQwZDkyNzNlMGFkZGMwNDk0IiwidGFnIjoiIn0%3D; expires=Thu, 04 Dec 2025 13:02:13 GMT; Max-Age=7200; path=/; httponly; samesite=lax
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;status&quot;: &quot;stored&quot;,
    &quot;summary&quot;: {
        &quot;greenlake&quot;: {
            &quot;success&quot;: true,
            &quot;code&quot;: 204,
            &quot;error&quot;: null,
            &quot;skipped&quot;: false,
            &quot;note&quot;: &quot;GreenLake/Aruba Central overgeslagen: checkbox Aruba Central niet aangevinkt.&quot;
        },
        &quot;workspaceCredentials&quot;: {
            &quot;success&quot;: true,
            &quot;code&quot;: 204,
            &quot;error&quot;: null,
            &quot;skipped&quot;: false,
            &quot;note&quot;: &quot;GreenLake/Aruba Central overgeslagen: checkbox Aruba Central niet aangevinkt.&quot;
        },
        &quot;workspaceToken&quot;: {
            &quot;success&quot;: true,
            &quot;code&quot;: 204,
            &quot;error&quot;: null,
            &quot;skipped&quot;: false,
            &quot;note&quot;: &quot;GreenLake/Aruba Central overgeslagen: checkbox Aruba Central niet aangevinkt.&quot;
        },
        &quot;workspaceUser&quot;: {
            &quot;success&quot;: true,
            &quot;code&quot;: 204,
            &quot;error&quot;: null,
            &quot;skipped&quot;: false,
            &quot;note&quot;: &quot;GreenLake/Aruba Central overgeslagen: checkbox Aruba Central niet aangevinkt.&quot;
        },
        &quot;subscription&quot;: {
            &quot;success&quot;: true,
            &quot;code&quot;: 204,
            &quot;error&quot;: null,
            &quot;skipped&quot;: false,
            &quot;note&quot;: &quot;GreenLake/Aruba Central overgeslagen: checkbox Aruba Central niet aangevinkt.&quot;
        },
        &quot;centralProvision&quot;: {
            &quot;success&quot;: true,
            &quot;code&quot;: 204,
            &quot;error&quot;: null,
            &quot;skipped&quot;: false,
            &quot;note&quot;: &quot;GreenLake/Aruba Central overgeslagen: checkbox Aruba Central niet aangevinkt.&quot;
        },
        &quot;freshdesk&quot;: {
            &quot;success&quot;: false,
            &quot;code&quot;: 0,
            &quot;error&quot;: &quot;Bedrijfsnaam ontbreekt, Freshdesk name/domains niet gezet.&quot;,
            &quot;skipped&quot;: false,
            &quot;note&quot;: &quot;Bedrijfsnaam ontbreekt, Freshdesk name/domains niet gezet.&quot;
        },
        &quot;freshdeskContact&quot;: {
            &quot;success&quot;: false,
            &quot;code&quot;: 0,
            &quot;error&quot;: &quot;Geen Freshdesk company_id gevonden, contact niet aangemaakt.&quot;,
            &quot;skipped&quot;: false,
            &quot;note&quot;: &quot;Geen Freshdesk company_id gevonden, contact niet aangemaakt.&quot;
        },
        &quot;zabbix&quot;: {
            &quot;success&quot;: false,
            &quot;code&quot;: 0,
            &quot;error&quot;: &quot;Bedrijfsnaam ontbreekt, hostgroup naam niet gezet.&quot;,
            &quot;skipped&quot;: false,
            &quot;note&quot;: &quot;Bedrijfsnaam ontbreekt, hostgroup naam niet gezet.&quot;
        },
        &quot;fortiManager&quot;: {
            &quot;success&quot;: false,
            &quot;code&quot;: 0,
            &quot;error&quot;: &quot;FortiManager ADOM aanmaken faalde.&quot;,
            &quot;skipped&quot;: false,
            &quot;note&quot;: &quot;FortiManager ADOM aanmaken faalde.&quot;
        }
    }
}</code>
 </pre>
    </span>
<span id="execution-results-POSTsubmit_managed" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTsubmit_managed"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTsubmit_managed"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTsubmit_managed" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTsubmit_managed">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTsubmit_managed" data-method="POST"
      data-path="submit_managed"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTsubmit_managed', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTsubmit_managed"
                    onclick="tryItOut('POSTsubmit_managed');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTsubmit_managed"
                    onclick="cancelTryOut('POSTsubmit_managed');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTsubmit_managed"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>submit_managed</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTsubmit_managed"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTsubmit_managed"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-POSTsubmit_secure_connected">POST submit_secure_connected</h2>

<p>
</p>



<span id="example-requests-POSTsubmit_secure_connected">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/submit_secure_connected" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/submit_secure_connected"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTsubmit_secure_connected">
            <blockquote>
            <p>Example response (201):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
set-cookie: laravel-session=eyJpdiI6ImNQYnhhTHRPKzJsd3N6ZUJaSGNieWc9PSIsInZhbHVlIjoiK1pERlpvcmdBUmNTbFg5OUF0bXQydUFwVGgwWEZtVTM4WklmVFBtZVVIWDJUOVdiS25EZnJUTE1aQU5YOVRJeFEyS2RzWE4vQnNmcy9nNjV6NEdORGNYZERPaml0RStIUTRjRVB2Tm9JK3FrYUlCRlRFS0dzV0dnRjhKWXRDcisiLCJtYWMiOiI0NDFhZDE4MTMxYTFjN2YyZDc3NWU3YjgyNTIwNDY0NTIwODdiNGQ1NjA0YjFlMmE2NzJhNmU0MzFhMTVmYjQwIiwidGFnIjoiIn0%3D; expires=Thu, 04 Dec 2025 13:02:16 GMT; Max-Age=7200; path=/; httponly; samesite=lax
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;status&quot;: &quot;stored&quot;,
    &quot;summary&quot;: {
        &quot;freshdesk&quot;: {
            &quot;success&quot;: false,
            &quot;code&quot;: 0,
            &quot;error&quot;: &quot;Geen workspace match, Freshdesk klant niet aangemaakt.&quot;,
            &quot;skipped&quot;: false,
            &quot;note&quot;: &quot;Geen workspace match, Freshdesk klant niet aangemaakt.&quot;
        },
        &quot;freshdeskContact&quot;: {
            &quot;success&quot;: false,
            &quot;code&quot;: 0,
            &quot;error&quot;: null,
            &quot;skipped&quot;: false,
            &quot;note&quot;: &quot;Geen response ontvangen van de service.&quot;
        }
    }
}</code>
 </pre>
    </span>
<span id="execution-results-POSTsubmit_secure_connected" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTsubmit_secure_connected"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTsubmit_secure_connected"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTsubmit_secure_connected" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTsubmit_secure_connected">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTsubmit_secure_connected" data-method="POST"
      data-path="submit_secure_connected"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTsubmit_secure_connected', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTsubmit_secure_connected"
                    onclick="tryItOut('POSTsubmit_secure_connected');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTsubmit_secure_connected"
                    onclick="cancelTryOut('POSTsubmit_secure_connected');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTsubmit_secure_connected"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>submit_secure_connected</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTsubmit_secure_connected"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTsubmit_secure_connected"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-POSTsla-updaten">POST sla-updaten</h2>

<p>
</p>



<span id="example-requests-POSTsla-updaten">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/sla-updaten" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/sla-updaten"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTsla-updaten">
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
set-cookie: laravel-session=eyJpdiI6ImlFSm1ybE5jcGVRSnIvVHFzTXBldXc9PSIsInZhbHVlIjoia2dIM3lKOFA4cjNCMDJJQ2Joa3M3OU5WTkl0TDBhUXZSN2gzUytyN21MbnVLb0R1NDR6djcwclZhYWNUYjVmSUx3bFNDaEVmVGFuMlVMQktQQzFMeFVadVhWSXFsN2JSZ3dITTR2MDVpOWZwNFh3SGpyWFRaeG1uN0trNC9MMjciLCJtYWMiOiI2NmYwOGU5NTlkODg0ODVjYTI5MGJkOGM5NjgwYmExZTM2NTgzMzQ5ZTM5OWNiZjlhMGQ0M2FiYmQ4ZGU1ZDM1IiwidGFnIjoiIn0%3D; expires=Thu, 04 Dec 2025 13:02:16 GMT; Max-Age=7200; path=/; httponly; samesite=lax
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;status&quot;: &quot;error&quot;,
    &quot;error&quot;: &quot;SLA veld ontbreekt in het verzoek.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTsla-updaten" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTsla-updaten"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTsla-updaten"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTsla-updaten" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTsla-updaten">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTsla-updaten" data-method="POST"
      data-path="sla-updaten"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTsla-updaten', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTsla-updaten"
                    onclick="tryItOut('POSTsla-updaten');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTsla-updaten"
                    onclick="cancelTryOut('POSTsla-updaten');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTsla-updaten"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>sla-updaten</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTsla-updaten"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTsla-updaten"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-POSTtenant-api-client-create">POST tenant-api-client-create</h2>

<p>
</p>



<span id="example-requests-POSTtenant-api-client-create">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/tenant-api-client-create" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/tenant-api-client-create"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTtenant-api-client-create">
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
set-cookie: laravel-session=eyJpdiI6IlpOUGtqbjZ6VHNQOWJIUFE1ZVBMQmc9PSIsInZhbHVlIjoiWWtJSWFZR2c0M2hiWHordjFoNkp0cW9QOUE3ZGhPYlYxUmZlWUw2L205SnBMK2FGVkJGRTFucGFTdWZqcWhLeDY2cGE4cy8zSXlRdnprRGlLdjRJSjR1OG5BU2dNQWsyL3p0NWhicGdrMlhYUEtnTDJOWlIzYWd3Zms3bHNPNDIiLCJtYWMiOiIyNGQyNDI2MmNhNzg3MmM2YWE4ODMzODI3OWEyYzMxZGQ3MWM1YmNkN2Y3M2Q4YTVkMzAxNWNmYzNjOWZiNmNkIiwidGFnIjoiIn0%3D; expires=Thu, 04 Dec 2025 13:02:16 GMT; Max-Age=7200; path=/; httponly; samesite=lax
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;error&quot;: &quot;workspaceId en workspaceName zijn verplicht.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTtenant-api-client-create" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTtenant-api-client-create"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTtenant-api-client-create"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTtenant-api-client-create" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTtenant-api-client-create">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTtenant-api-client-create" data-method="POST"
      data-path="tenant-api-client-create"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTtenant-api-client-create', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTtenant-api-client-create"
                    onclick="tryItOut('POSTtenant-api-client-create');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTtenant-api-client-create"
                    onclick="cancelTryOut('POSTtenant-api-client-create');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTtenant-api-client-create"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>tenant-api-client-create</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTtenant-api-client-create"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTtenant-api-client-create"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETgreenlake_workspaces">GET greenlake_workspaces</h2>

<p>
</p>



<span id="example-requests-GETgreenlake_workspaces">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/greenlake_workspaces" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/greenlake_workspaces"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETgreenlake_workspaces">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
set-cookie: XSRF-TOKEN=eyJpdiI6IjljaHZrREJsN1dKWWlZb0F1VzRhNnc9PSIsInZhbHVlIjoiUUFaK0RJbEtqeTMzVkNPM0VIS1NLVm9VRjV4enpzMTh1ZGs4a1dQUFdmeHJnZDJNcWVWWmpqdWZvVW1DY01rNlRMb1JxeHNGT1NRb081VUQ3M3Ivd1VhN0wvWjR1RWhESktod3ltN1BtTkxDcjd5UmpsU0JjRWZSWVZlbTFxME4iLCJtYWMiOiJlYWRiOTFkM2VkNzQxMGI3Y2I3ZWYzYjJiZDM0ODE1N2YxZTY2NzRlNzJiYmI5ODFlZWVhYzk1NWYxMDQ4NjY0IiwidGFnIjoiIn0%3D; expires=Thu, 04 Dec 2025 13:02:17 GMT; Max-Age=7200; path=/; samesite=lax; laravel-session=eyJpdiI6InBhM3FzeERXUmRXRWJtTEVMMmpBT0E9PSIsInZhbHVlIjoiY2lHcHdteVExL2tDNk04elk0NmhvZlVXdEU5aVJXL3o0TTNhMHludnROa2FPallXUXBhQkNjQk9DOE9odk43R2NjbnB3VC9vNVhqL0lSSWVZU3ZrMVVxNW81WC9MRHVnUmx4czFydHc0SHZUeHpQWVd3dzU0VWo2c1BJT2FXa0siLCJtYWMiOiI2OTcyNjMzZmNjYmY1MWM3M2U1MWY0NDhhOTU2MDdhMWIyNDQzZDcwMzIxZmEwY2ZkMzg3ZTA4NzJlZDIzM2UwIiwidGFnIjoiIn0%3D; expires=Thu, 04 Dec 2025 13:02:17 GMT; Max-Age=7200; path=/; httponly; samesite=lax
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;status_code&quot;: 200,
    &quot;response&quot;: {
        &quot;offset&quot;: 0,
        &quot;count&quot;: 97,
        &quot;total&quot;: 97,
        &quot;items&quot;: [
            {
                &quot;id&quot;: &quot;6d64f048-b322-11f0-a438-6695b0842a9c&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-10-27T10:48:09.731911&quot;,
                &quot;updatedAt&quot;: &quot;2025-10-27T10:48:12.569002&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;degheel&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;MSP_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;bd143c76-b349-11f0-bd02-5e72baa72a16&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 2,
                &quot;createdAt&quot;: &quot;2025-10-27T15:29:33.786013&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-03T09:10:18.472895&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;tes tenant&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;MSP_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;4954b22e-b895-11f0-a9a2-2a781db1e5a5&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-03T09:12:57.410417&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-03T09:13:00.160553&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;test-mike&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;MSP_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;5005a6f8-b8c4-11f0-aec4-ca17f7b7efce&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-03T14:49:34.808544&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-03T14:49:37.973731&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;test-abc&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;9edbb9dc-bda3-11f0-85be-6695b0842a9c&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-09T19:38:09.459115&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-09T19:38:15.281521&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;mmm&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;cef40d06-bda6-11f0-bba9-4e27d9511e8e&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-09T20:00:58.617543&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-09T20:01:01.912392&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;jojojo&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;e12f1ea0-bda8-11f0-9c75-4e27d9511e8e&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-09T20:15:48.367361&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-09T20:15:51.293936&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;bbbcaroline&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;0d4678bc-bda9-11f0-a4b7-02474a0c22a3&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-09T20:17:02.192337&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-09T20:17:04.920128&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;cccefteliee&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;3b5d680a-bda9-11f0-a96b-6ad2ec972721&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-09T20:18:19.481136&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-09T20:18:23.011568&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;aiaiaiwe&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;109b1468-bdaa-11f0-ba50-7ee70f4d0422&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-09T20:24:17.333982&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-09T20:24:20.263599&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;tatuatuatua&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;a4a60460-bdaa-11f0-a6d2-2a781db1e5a5&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-09T20:28:25.580227&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-09T20:28:28.356746&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;bobobob&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;5eb51134-bdab-11f0-badd-6ad2ec972721&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-09T20:33:37.754722&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-09T20:33:40.857738&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;cawcawcwoo&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;bfc7f89e-c132-11f0-94f3-ee14dffd3dc9&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-14T08:20:16.204532&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-14T08:20:21.270811&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;kkkk&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;ded00766-c139-11f0-8d00-b6384bafbe13&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-14T09:11:14.802164&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-14T09:11:18.986132&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;zozozozo&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;050149b2-c140-11f0-ac7d-7e879d307b46&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-14T09:55:15.822323&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-14T09:55:18.960524&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;wwww&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;5758df56-c148-11f0-b0f3-f6ddc90f37a4&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-14T10:54:49.887454&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-14T10:54:54.893066&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;wievbiwiw&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;cf947a02-c396-11f0-9704-7e879d307b46&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-17T09:21:34.710459&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-17T09:21:38.112887&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;iwieieiwa&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;57364bf6-c39d-11f0-a9d7-f6ddc90f37a4&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-17T10:08:19.401551&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-17T10:08:22.683109&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;boerieiejbenjiw&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;4f04c55e-c3a0-11f0-9d93-ee14dffd3dc9&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-17T10:29:33.993433&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-17T10:29:37.320121&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;jiphyahahwyee&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;09fd4656-c3a1-11f0-81e3-7e1bc4b73979&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-17T10:34:47.708880&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-17T10:34:50.987696&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;jiphyahahwyeeerrt&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;5786997a-c3a3-11f0-b0f3-f6ddc90f37a4&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-17T10:51:16.759740&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-17T10:51:20.313462&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;eoeoawiwe&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;9c565c78-c3a5-11f0-a5c6-16fb32c4d19a&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-17T11:07:31.206410&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-17T11:07:34.165497&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;wqieslisksks&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;16667300-c3af-11f0-a9d7-f6ddc90f37a4&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-17T12:15:21.487796&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-17T12:15:27.805737&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;tautiwoei&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;953bde22-c3af-11f0-a5c6-16fb32c4d19a&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-17T12:18:54.249735&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-17T12:18:58.021478&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;owieosieai&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;de41d326-c3b2-11f0-a949-daf937beacc8&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-17T12:42:25.236461&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-17T12:42:28.827619&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;benopsiepoe&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;dc6a7048-c3b3-11f0-a9a0-da37e2722c4e&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-17T12:49:31.710002&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-17T12:49:35.267106&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;bibaoboei&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;959e690c-c3b4-11f0-b0f3-f6ddc90f37a4&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-17T12:54:42.374504&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-17T12:54:45.550681&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;anoueiwisj&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;a1bf981a-c3b8-11f0-9d93-ee14dffd3dc9&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-17T13:23:40.753843&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-17T13:23:44.523045&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;mikeanoumij&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;25c48c10-c3b9-11f0-bdde-cea98c136d88&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-17T13:27:22.193226&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-17T13:27:25.657227&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;anoumijmike&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;d7e26f02-c3b9-11f0-a9d7-f6ddc90f37a4&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-17T13:32:21.046087&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-17T13:32:25.522460&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;edithanou&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;e75789c0-c3bb-11f0-b0f3-f6ddc90f37a4&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-17T13:47:05.982596&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-17T13:47:09.822296&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;mijeiwos&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;69a9da32-c541-11f0-9c08-4ee84d530912&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-19T12:15:18.818023&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-19T12:15:22.375380&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;test-vdm-workspace&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;f6ef4c14-c54c-11f0-a904-f25f91fad6e1&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-19T13:38:00.757378&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-19T13:38:04.881665&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;sdfghjkl&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;66b1db96-c6ee-11f0-b2e0-163afaa00e5a&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-21T15:26:08.001457&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-21T15:26:11.003407&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;mik-test&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;3bdc5c6a-c6ef-11f0-a4c6-72add11c026c&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-21T15:32:05.644337&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-21T15:32:08.793722&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;t-es-t-mike&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;73cfe2aa-c84c-11f0-8292-4ee84d530912&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-23T09:11:53.944838&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-23T09:11:58.386295&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;test-m-ijden&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;6c3fe8e2-c855-11f0-b364-da99fd584828&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-23T10:16:06.860641&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-23T10:16:09.914543&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;demo-vdm&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;cf9060da-c85e-11f0-83ee-8a04533b5ee7&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-23T11:23:18.663886&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-23T11:23:21.953891&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;rrrr&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;b2bfff1a-c868-11f0-b9c3-024ba5a467f2&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-23T12:34:05.299784&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-23T12:34:08.292733&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;test-b1-mvm&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;b9e63dd6-c868-11f0-a2cc-163afaa00e5a&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-23T12:34:17.314900&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-23T12:34:20.194201&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;test-b2-mvm&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;28f7f64c-c869-11f0-9957-163afaa00e5a&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-23T12:37:23.660093&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-23T12:37:27.023510&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;test-b3-mvm&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;30fe3f36-c869-11f0-a465-f62090a50c27&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-23T12:37:37.104711&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-23T12:37:39.802148&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;test-b4-mvm&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;f42c60b6-c86c-11f0-9b98-72add11c026c&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-23T13:04:33.048106&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-23T13:04:36.898830&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;bb-5&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;fb61d5a0-c86c-11f0-847e-f62090a50c27&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-23T13:04:45.107789&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-23T13:04:47.959090&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;bb-6&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;5e82f67c-c873-11f0-9af8-f25f91fad6e1&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-23T13:50:28.472631&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-23T13:50:31.653016&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;testb100&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;64050522-c873-11f0-a65a-4ee84d530912&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-23T13:50:37.694825&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-23T13:50:40.726772&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;testb101&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;91575332-c9ee-11f0-93b1-daec28efed73&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-25T11:04:52.988100&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-25T11:04:56.755023&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;bb-7&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;a10d5114-c9ee-11f0-b518-7a0351e5ec25&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-11-25T11:05:19.418717&quot;,
                &quot;updatedAt&quot;: &quot;2025-11-25T11:05:24.423122&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;bb-8&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;3cea62c4-ce91-11f0-aa7d-663762e96d7f&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-01T08:39:23.970744&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-01T08:39:27.661869&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;cab-12&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;92f2f178-ce95-11f0-838d-3e851f1ce81f&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-01T09:10:26.991933&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-01T09:10:31.509707&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;bca-21&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;abea39f0-ce97-11f0-9c2a-663762e96d7f&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-01T09:25:27.145093&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-01T09:25:31.116410&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;zzz-test&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;104daab6-ce9e-11f0-ae72-7a8b0e888aca&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-01T10:11:12.532590&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-01T10:11:16.446852&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;zoz-test&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;0bc87ec8-cea1-11f0-838d-3e851f1ce81f&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-01T10:32:33.899965&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-01T10:32:37.748833&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;caz-14&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;e995debc-cea1-11f0-b6e6-c26f7657b95c&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-01T10:38:45.682176&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-01T10:38:49.327919&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;caz-15&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;ebd96a84-cea3-11f0-8a8a-927a5b8dd7ef&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-01T10:53:08.366600&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-01T10:53:11.466347&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;qeb-16&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;ca553d5e-ceab-11f0-8b3f-c26f7657b95c&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-01T11:49:28.395999&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-01T11:49:31.418601&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;toz-17&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;d85a1f50-ceab-11f0-aa7d-663762e96d7f&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-01T11:49:51.629163&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-01T11:49:55.154187&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;siwi-18&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;3840e494-ceac-11f0-8cc4-8eed69d17510&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-01T11:52:32.741249&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-01T11:52:35.815432&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;ozo-19&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;46659966-ceac-11f0-b106-7a8b0e888aca&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-01T11:52:56.265468&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-01T11:53:01.162571&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;aaiw-20&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;1a852c02-cead-11f0-8599-663762e96d7f&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-01T11:58:52.181711&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-01T11:58:55.177606&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;zzz-20&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;26ae44fa-cead-11f0-a554-d66f34fa74a3&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-01T11:59:12.554966&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-01T11:59:15.885224&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;wow-12&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;c6c0e6da-ceaf-11f0-b763-7a8b0e888aca&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-01T12:18:00.259690&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-01T12:18:03.627197&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;abc-19&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;250d11e4-ceb2-11f0-aa7d-663762e96d7f&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-01T12:34:57.612509&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-01T12:35:02.793156&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;owo32&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;935aa0d4-ceb3-11f0-9c2a-663762e96d7f&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-01T12:45:11.846701&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-01T12:45:18.972247&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;wiei-9&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;c25e2bfe-ceb7-11f0-a554-d66f34fa74a3&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-01T13:15:08.898066&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-01T13:15:15.628975&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;iwiw&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;a5824526-ceba-11f0-b518-7a0351e5ec25&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-01T13:35:49.102247&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-01T13:35:52.646170&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;fgiew-12&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;f8f1269a-cebb-11f0-ab86-d66f34fa74a3&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-01T13:45:18.401201&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-01T13:45:22.305108&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;apacheiw-3&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;2b4ef73e-cebc-11f0-951e-7a8b0e888aca&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-01T13:46:43.074527&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-01T13:46:46.861121&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;uiwi-40&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;9bfc7128-cebc-11f0-950e-663762e96d7f&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-01T13:49:51.802761&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-01T13:49:55.344080&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;ryerhej-21&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;81e6285a-cebd-11f0-838d-3e851f1ce81f&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-01T13:56:17.659194&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-01T13:56:21.402184&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;tree-14&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;921f94d0-cebe-11f0-bbe4-7a0351e5ec25&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-01T14:03:54.303663&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-01T14:03:57.841505&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;fab12&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;9cabe71e-cebe-11f0-ab86-d66f34fa74a3&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-01T14:04:11.963715&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-01T14:04:17.408476&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;biwi-14&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;c25782c0-cebe-11f0-950e-663762e96d7f&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-01T14:05:15.200035&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-01T14:05:18.688845&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;ytr-21&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;07c54686-cec3-11f0-aa7d-663762e96d7f&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-01T14:35:49.707936&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-01T14:35:54.210191&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;tre-012&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;0c3b47ec-cec3-11f0-8a8a-927a5b8dd7ef&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-01T14:35:57.503661&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-01T14:36:03.889092&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;trse-015&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;f11f4574-cec4-11f0-aa7d-663762e96d7f&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-01T14:49:30.945387&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-01T14:49:36.451683&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;trse-012&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;a9bae3b8-cf51-11f0-93b1-daec28efed73&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-02T07:36:49.967175&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-02T07:36:53.626334&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;tiei-12&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;a135ef68-cf55-11f0-9fe8-daec28efed73&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-02T08:05:13.592066&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-02T08:05:18.004736&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;riwiwi-29&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;cb4fd354-cf55-11f0-9811-daec28efed73&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-02T08:06:24.526522&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-02T08:06:30.896822&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;riwiwi-30&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;acaa87c6-cf57-11f0-bb09-7a0351e5ec25&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-02T08:19:51.807167&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-02T08:19:55.410142&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;gfds-15&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;35d0b00c-cf58-11f0-8599-663762e96d7f&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-02T08:23:41.884041&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-02T08:23:45.620880&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;gfds-19&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;50f275fe-cf59-11f0-b262-d66f34fa74a3&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-02T08:31:36.905825&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-02T08:31:40.852812&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;trdfgf-21&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;5acbc5b2-cf59-11f0-8a8a-927a5b8dd7ef&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-02T08:31:53.611505&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-02T08:32:01.591026&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;ikm-30&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;10a4f47e-cf5c-11f0-9fd8-daec28efed73&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-02T08:51:17.869214&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-02T08:51:22.130368&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;gfdsgg-89&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;193181c0-cf5c-11f0-8cd6-8eed69d17510&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-02T08:51:31.988483&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-02T08:51:39.271534&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;qidifjjej 30&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;890ddf38-cf5d-11f0-9fe8-daec28efed73&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-02T09:01:49.145460&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-02T09:01:54.621221&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;tosojwjw-10&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;9288cbea-cf5d-11f0-8d6e-3e851f1ce81f&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-02T09:02:04.981401&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-02T09:02:10.528251&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;fjsjwjeh-14&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;328ccb8c-cf5e-11f0-a499-c26f7657b95c&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-02T09:06:33.372357&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-02T09:06:37.445272&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;wjiwiwjieg&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;3cf012f0-cf5e-11f0-a499-c26f7657b95c&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-02T09:06:51.008084&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-02T09:06:55.845092&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;dgfghjdj&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;6a164ad6-cf60-11f0-8d6e-3e851f1ce81f&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-02T09:22:25.627499&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-02T09:22:30.725761&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;100-Pico-bello-bv&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;66b26a26-cf62-11f0-838d-3e851f1ce81f&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-02T09:36:38.873068&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-02T09:36:43.158604&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;210-mike-verstappe&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;fc3025fc-cf67-11f0-8cc4-8eed69d17510&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-02T10:16:37.403345&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-02T10:16:40.859906&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;011-Mikebv&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;732ee7f6-cf68-11f0-ab86-d66f34fa74a3&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-02T10:19:56.856885&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-02T10:20:04.190644&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;111-QMonkeys&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;79d8d45e-cf68-11f0-8cd6-8eed69d17510&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-02T10:20:08.123960&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-02T10:20:12.270189&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;mikevdm-11&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;381d1f10-cf69-11f0-8cc4-8eed69d17510&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-02T10:25:27.223529&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-02T10:25:32.744648&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;tyruyhd-11&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;9c42236a-cf77-11f0-b763-7a8b0e888aca&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-02T12:08:28.154264&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-02T12:08:31.588450&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;200-TESTcc&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            },
            {
                &quot;id&quot;: &quot;2aff4a1e-d0ff-11f0-8d6e-3e851f1ce81f&quot;,
                &quot;type&quot;: &quot;workspace&quot;,
                &quot;generation&quot;: 1,
                &quot;createdAt&quot;: &quot;2025-12-04T10:51:20.869819&quot;,
                &quot;updatedAt&quot;: &quot;2025-12-04T10:51:26.215554&quot;,
                &quot;resourceUri&quot;: null,
                &quot;workspaceName&quot;: &quot;now-Ee&quot;,
                &quot;createdBy&quot;: &quot;m.vandermijden@student.fontys.nl&quot;,
                &quot;workspaceType&quot;: null,
                &quot;inventoryOwnership&quot;: &quot;CUSTOMER_OWNED_INVENTORY&quot;
            }
        ]
    },
    &quot;body&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-GETgreenlake_workspaces" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETgreenlake_workspaces"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETgreenlake_workspaces"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETgreenlake_workspaces" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETgreenlake_workspaces">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETgreenlake_workspaces" data-method="GET"
      data-path="greenlake_workspaces"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETgreenlake_workspaces', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETgreenlake_workspaces"
                    onclick="tryItOut('GETgreenlake_workspaces');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETgreenlake_workspaces"
                    onclick="cancelTryOut('GETgreenlake_workspaces');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETgreenlake_workspaces"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>greenlake_workspaces</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETgreenlake_workspaces"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETgreenlake_workspaces"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETlatest_workspace_match">GET latest_workspace_match</h2>

<p>
</p>



<span id="example-requests-GETlatest_workspace_match">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/latest_workspace_match" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/latest_workspace_match"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETlatest_workspace_match">
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
set-cookie: XSRF-TOKEN=eyJpdiI6InpRbzZEK25rbmordVdmUHJ6QTBLK1E9PSIsInZhbHVlIjoiV2lSa0h0NjgyZnlTK0UwSjhGY3R1Z09YYkdSQWJqSW5QdTU1dllncW1wU2xncVo3SktpRFpkdHdpMWc3bzE3TkpMeWYwQzBzdlkwYnE3T0hxL0Y1R2hUdGxsR2kxUXhKVkM4djhyYkszTDVUeHAxK3lNUUxVS1MySENyR1dQNWsiLCJtYWMiOiI0YzhiYjU1NTg5NGI5ZjMxMWRmYTg3ZjY4YTU3YmE3ZWI4Y2RkMDFlNWUxNGMzMjVkYTA2MjFiNGNkMTllM2RhIiwidGFnIjoiIn0%3D; expires=Thu, 04 Dec 2025 13:02:17 GMT; Max-Age=7200; path=/; samesite=lax; laravel-session=eyJpdiI6Im5IY00xblJOZDcrc0xmNk9DQnU1SVE9PSIsInZhbHVlIjoiQVYzR2NoRkI3OUhJV3R3Tm9md0sxT3A2Yk1FMDBYNCtUcDN1cW1Fdk1Ud1RKMmZoZlZudVhycTlGZTdvUXdCb1kybzdrSnpQVkFFbDlFZG9aU29iT3UvK3BMbTcxdDhTODE1MGRickpXMzRHZngrSjcvdFR4bWxOc1pTbkFBVUMiLCJtYWMiOiJjMzE3ZGZhYmQ2ZDA5N2ExYjNhZGM0MTM0NDQ1YzYyMDY5NDc2MTkyMTkxYjFiMGYzMmQ4M2Y3ZDEzYjE0ZmYxIiwidGFnIjoiIn0%3D; expires=Thu, 04 Dec 2025 13:02:17 GMT; Max-Age=7200; path=/; httponly; samesite=lax
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;matchFound&quot;: false,
    &quot;reason&quot;: &quot;Geen eerdere inzending gevonden.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETlatest_workspace_match" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETlatest_workspace_match"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETlatest_workspace_match"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETlatest_workspace_match" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETlatest_workspace_match">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETlatest_workspace_match" data-method="GET"
      data-path="latest_workspace_match"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETlatest_workspace_match', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETlatest_workspace_match"
                    onclick="tryItOut('GETlatest_workspace_match');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETlatest_workspace_match"
                    onclick="cancelTryOut('GETlatest_workspace_match');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETlatest_workspace_match"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>latest_workspace_match</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETlatest_workspace_match"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETlatest_workspace_match"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

            

        
    </div>
    <div class="dark-box">
                    <div class="lang-selector">
                                                        <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                                        <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                            </div>
            </div>
</div>
</body>
</html>
