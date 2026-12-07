<?php
namespace DMJohnson\Hyperfocus;

/** A listing of well-known link types.
 * 
 * All values are valid `rel` values, but this is not meant to encapsulate all possible `rel` 
 * values. Rather, it focuses specifically on those that:
 * 
 *  1. Are intended to point to a "primary" resource (i.e. a page of the application, not an icon or stylesheet or such)
 *  2. Actually describe the semantic meaning of the content being linked (i.e. excluding "annotations" such as nofollow)
 */
enum LinkRelType: string{
    /** Refers to a resource that is the subject of the link's context. RFC 6903, Section 2 */
    case About = 'about';
    /** Alternate representations of the current document. */
    case Alternate = 'alternate';
    /** Refers to an appendix. HTML 4.01 Specification*/
    case Appendix = 'appendix';
    /** Refers to a collection of records, documents, or other materials of historical interest. HTML5. */
    case Archives = 'archives';
    /** Refers to the context's author. HTML. See also `Me`.*/
    case Author = 'author';
    /** Gives a permanent link to use for bookmarking purposes. HTML. */
    case Bookmark = 'bookmark';
    /** Designates the preferred version of a resource (the IRI and its contents). RFC 6596 */
    case Canonical = 'canonical';
    /** Refers to a chapter in a collection of resources. HTML 4.01 Specification*/
    case Chapter = 'chapter';
    /** A collection of which the current resource is a member. Inverse of `Item`. RFC 6573 */
    case Collection = 'collection';
    /** Refers to a table of contents. HTML 4.01 Specification*/
    case Contents = 'contents';
    /** The document linked to was later converted to the document that contains this link relation. For example, an RFC can have a link to the Internet-Draft that became the RFC; in that case, the link relation would be "convertedFrom". RFC 7991 This relation is different than "predecessor-version" in that "predecessor-version" is for items in a version control system. It is also different than "previous" in that this relation is used for converted resources, not those that are part of a sequence of resources.*/
    case ConvertedFrom = 'convertedfrom';
    /** Refers to a copyright statement that applies to the link's context. HTML 4.01 Specification*/
    case Copyright = 'copyright';
    /** The target IRI points to a resource where a submission form can be obtained. RFC 6861*/
    case CreateForm = 'create-form';
    /** Refers to a resource containing the most recent item(s) in a collection of resources. RFC 5005 */
    case Current = 'current';
    /** Refers to a resource that can be used to edit the link's context. RFC 5023*/
    case Edit = 'edit';
    /** The target IRI points to a resource where a submission form for editing associated resource can be obtained. RFC 6861*/
    case EditForm = 'edit-form';
    /** Refers to a resource that can be used to edit media associated with the link's context. RFC 5023*/
    case EditMedia = 'edit-media';
    /** An IRI that refers to the furthest preceding resource in a series of resources. RFC 8288 This relation type registration did not indicate a reference. Originally requested by Mark Nottingham in December 2004.*/
    case First = 'first';
    /** Refers to a glossary of terms. HTML 4.01 Specification*/
    case Glossary = 'glossary';
    /** Refers to context-sensitive help. HTML*/
    case Help = 'help';
    /** Refers to an index. Navigational rather than indicating membership; see also `Collection`. HTML 4.01 Specification. */
    case Index = 'index';
    /** Refers to an item which is a member of the current collection; inverse of `Collection`. RFC 6573 */
    case Item = 'item';
    /** An IRI that refers to the furthest following resource in a series of resources. RFC 8288 */
    case Last = 'last';
    /** Points to a resource containing the latest (e.g., current) version of the context. RFC 5829*/
    case LatestVersion = 'latest-version';
    /** Refers to a license associated with this context. RFC 4946 For implications of use in HTML, see: http://www.w3.org/TR/html5/links.html#link-type-license*/
    case License = 'license';
    /** Indicates that the current document represents the person who owns the linked content. This is a bi-directional relationship indicating that both URLs in some way represent the same person (e.g. a link from an author profile page on a blog to that same author's social media). See also `Author`. */
    case Me = 'me';
    /** Indicates that the link's context is a part of a series, and that the next in the series is the link target. HTML */
    case Next = 'next';
    /** Indicates a resource where payment is accepted. RFC 8288 This relation type registration did not indicate a reference. It is meant as a general way to facilitate acts of payment, and thus this specification makes no assumptions on the type of payment or transaction protocol. Examples may include a web page where donations are accepted or where goods and services are available for purchase. rel="payment" is not intended to initiate an automated transaction. In Atom documents, a link element with a rel="payment" attribute may exist at the feed/channel level and/or the entry/item level. For example, a rel="payment" link at the feed/channel level may point to a "tip jar" URI, whereas an entry/ item containing a book review may include a rel="payment" link that points to the location where the book may be purchased through an online retailer.*/
    case Payment = 'payment';
    /** Points to a resource containing the predecessor version in the version history. RFC 5829*/
    case PredecessorVersion = 'predecessor-version';
    /** Indicates that the link's context is a part of a series, and that the previous in the series is the link target. HTML */
    case Prev = 'prev';
    /** Refers to a resource that provides a preview of the link's context. RFC 6903, Section 3*/
    case Preview = 'preview';
    /** Gives a link to information about the data collection and usage practices that apply to the current document. */
    case PrivacyPolicy = 'privacy-policy';
    /** Identifies a related resource. RFC 4287*/
    case Related = 'related';
    /** Identifies a resource that is a reply to the context of the link. RFC 4685*/
    case Replies = 'replies';
    /** Gives a link to a resource that can be used to search through the current document and its related pages. */
    case Search = 'search';
    /** Refers to a section in a collection of resources. HTML 4.01 Specification*/
    case Section = 'section';
    /** Conveys an identifier for the link's context. RFC 4287*/
    case Self = 'self';
    /** Refers to a resource that is within a context that is sponsored (such as advertising or another compensation agreement). Google Blog post 09-2019*/
    case Sponsored = 'sponsored';
    /** Refers to the first resource in a collection of resources. HTML 4.01 Specification*/
    case Start = 'start';
    /** Identifies a resource that represents the context's status. RFC 8631*/
    case Status = 'status';
    /** Refers to a resource serving as a subsection in a collection of resources. HTML 4.01 Specification*/
    case Subsection = 'subsection';
    /** Points to a resource containing the successor version in the version history. RFC 5829*/
    case SuccessorVersion = 'successor-version';
    /** Identifies a resource that provides information about the context's retirement policy. RFC 8594*/
    case Sunset = 'sunset';
    /** Gives a tag (identified by the given address) that applies to the current document. HTML*/
    case Tag = 'tag';
    /** Refers to the terms of service associated with the link's context. RFC 6903, Section 5*/
    case TermsOfService = 'terms-of-service';
    /** Refers to a resource identifying the abstract semantic type of which the link's context is considered to be an instance. RFC 6903, Section 6*/
    case Type = 'type';
    /** Refers to a parent document in a hierarchy of documents. RFC 8288 This relation type registration did not indicate a reference. Requested by Noah Slater.*/
    case Up = 'up';
    /** Points to a resource containing the version history for the context. RFC 5829*/
    case VersionHistory = 'version-history';
    /** Identifies a resource that is the source of the information in the link's context. RFC 4287*/
    case Via = 'via';
    /** Points to a working copy for this resource. RFC 5829*/
    case WorkingCopy = 'working-copy';
    /** Points to the versioned resource from which this working copy was obtained. RFC 5829*/
    case WorkingCopyOf = 'working-copy-of';
}